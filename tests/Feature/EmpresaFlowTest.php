<?php

namespace Tests\Feature;

use App\Models\Empresa;
use App\Models\Enquadramento;
use App\Models\RegimeTributario;
use App\Models\TributacaoEmpresa;
use App\Models\Uf;
use App\Support\CnpjHelper;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\EmpresaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmpresaFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeders_populam_tabelas_de_referencia_e_demo(): void
    {
        $this->assertDatabaseCount('uf', 27);
        $this->assertDatabaseCount('regime_tributario', 3);
        $this->assertDatabaseCount('enquadramento', 3);

        $this->seed(EmpresaDemoSeeder::class);

        $this->assertDatabaseCount('empresa', 3);
        $this->assertDatabaseCount('tributacao_empresa', 4);
        $this->assertTrue(CnpjHelper::isValid('12.345.678/0001-95'));
        $this->assertTrue(CnpjHelper::isValid('23.456.789/0001-95'));
        $this->assertTrue(CnpjHelper::isValid('34.567.890/0001-30'));
    }

    public function test_hub_exibe_estado_vazio_e_empresas_recentes(): void
    {
        $response = $this->get(route('hub.index'));
        $response->assertOk()
            ->assertSee('Central de Empresas')
            ->assertSee('Nenhuma empresa cadastrada ainda');

        $this->seed(EmpresaDemoSeeder::class);

        $response = $this->get(route('hub.index'));
        $response->assertOk()
            ->assertSee('Petrolina Alimentos Ltda')
            ->assertSee('Distribuidora Vale do São Francisco');
    }

    public function test_cadastro_de_empresa_simples_nacional_exige_enquadramento(): void
    {
        $uf = Uf::where('sigla', 'PE')->firstOrFail();
        $simples = RegimeTributario::where('descricao', 'Simples Nacional')->firstOrFail();

        $response = $this->post(route('empresas.store'), [
            'razao_social' => 'Empresa Teste ME',
            'cnpj' => '12.345.678/0001-95',
            'ie' => '123456-78',
            'id_uf' => $uf->id_uf,
            'id_regime' => $simples->id_regime,
            'id_enquadramento' => '',
            'data_inicio' => '2026-01-01',
        ]);

        $response->assertSessionHasErrors('id_enquadramento');
        $this->assertDatabaseCount('empresa', 0);
    }

    public function test_cadastro_rejeita_cnpj_invalido_e_duplicado(): void
    {
        $uf = Uf::where('sigla', 'PE')->firstOrFail();
        $presumido = RegimeTributario::where('descricao', 'Lucro Presumido')->firstOrFail();

        $this->post(route('empresas.store'), [
            'razao_social' => 'Inválida Ltda',
            'cnpj' => '12.345.678/0001-00',
            'id_uf' => $uf->id_uf,
            'id_regime' => $presumido->id_regime,
            'data_inicio' => '2026-01-01',
        ])->assertSessionHasErrors('cnpj');

        $this->post(route('empresas.store'), [
            'razao_social' => 'Válida Ltda',
            'cnpj' => '12345678000195',
            'id_uf' => $uf->id_uf,
            'id_regime' => $presumido->id_regime,
            'data_inicio' => '2026-01-01',
        ])->assertRedirect();

        $this->assertDatabaseHas('empresa', ['cnpj' => '12.345.678/0001-95']);

        $this->post(route('empresas.store'), [
            'razao_social' => 'Duplicada Ltda',
            'cnpj' => '12.345.678/0001-95',
            'id_uf' => $uf->id_uf,
            'id_regime' => $presumido->id_regime,
            'data_inicio' => '2026-01-01',
        ])->assertSessionHasErrors('cnpj');
    }

    public function test_crud_completo_e_nao_sobreposicao_tributacao(): void
    {
        $ufPe = Uf::where('sigla', 'PE')->firstOrFail();
        $ufBa = Uf::where('sigla', 'BA')->firstOrFail();
        $simples = RegimeTributario::where('descricao', 'Simples Nacional')->firstOrFail();
        $presumido = RegimeTributario::where('descricao', 'Lucro Presumido')->firstOrFail();
        $me = Enquadramento::where('descricao', 'ME')->firstOrFail();

        // Create
        $response = $this->post(route('empresas.store'), [
            'razao_social' => 'Mercantil Sertão Ltda',
            'cnpj' => '12.345.678/0001-95',
            'ie' => '0011223-44',
            'id_uf' => $ufPe->id_uf,
            'id_regime' => $simples->id_regime,
            'id_enquadramento' => $me->id_enquadramento,
            'data_inicio' => '2025-01-01',
            'data_fim' => null,
        ]);

        $empresa = Empresa::firstOrFail();
        $response->assertRedirect(route('dashboard.show', $empresa));

        // Update company data
        $this->put(route('empresas.update', $empresa), [
            'razao_social' => 'Mercantil Sertão Atualizada Ltda',
            'cnpj' => '12.345.678/0001-95',
            'ie' => '9988776-55',
            'id_uf' => $ufBa->id_uf,
        ])->assertRedirect(route('empresas.edit', ['empresa' => $empresa, 'tab' => 'dados']));

        $empresa->refresh();
        $this->assertSame('Mercantil Sertão Atualizada Ltda', $empresa->razao_social);
        $this->assertSame($ufBa->id_uf, $empresa->id_uf);

        // Attempt overlapping tributacao while 2025-01-01 -> NULL is open
        $this->post(route('empresas.tributacoes.store', $empresa), [
            'id_regime' => $presumido->id_regime,
            'data_inicio' => '2026-01-01',
            'data_fim' => null,
        ])->assertSessionHasErrors('data_inicio');

        // Close first period on 2025-12-31
        $trib = $empresa->tributacoes()->firstOrFail();
        $this->put(route('empresas.tributacoes.update', [$empresa, $trib]), [
            'id_regime' => $simples->id_regime,
            'id_enquadramento' => $me->id_enquadramento,
            'data_inicio' => '2025-01-01',
            'data_fim' => '2025-12-31',
        ])->assertRedirect();

        // Now adding 2026-01-01 -> NULL succeeds and clears enquadramento for Lucro Presumido
        $this->post(route('empresas.tributacoes.store', $empresa), [
            'id_regime' => $presumido->id_regime,
            'id_enquadramento' => $me->id_enquadramento,
            'data_inicio' => '2026-01-01',
            'data_fim' => null,
        ])->assertRedirect();

        $novaTrib = TributacaoEmpresa::where('id_empresa', $empresa->id_empresa)
            ->where('id_regime', $presumido->id_regime)
            ->whereDate('data_inicio', '2026-01-01')
            ->first();

        $this->assertNotNull($novaTrib);
        $this->assertNull($novaTrib->id_enquadramento);

        // Historical lookup respects emission date from PDF rules
        $em2025 = $empresa->tributacaoNaData('2025-10-15');
        $em2026 = $empresa->tributacaoNaData('2026-03-10');
        $this->assertSame('Simples Nacional', $em2025?->regime?->descricao);
        $this->assertSame('Lucro Presumido', $em2026?->regime?->descricao);

        // Cannot delete last remaining period after removing one
        $this->delete(route('empresas.tributacoes.destroy', [$empresa, $novaTrib]))->assertRedirect();
        $this->delete(route('empresas.tributacoes.destroy', [$empresa, $trib]))->assertSessionHas('error');

        // Search modal JSON endpoint (masked and unmasked CNPJ)
        $this->getJson(route('empresas.buscar', ['q' => 'Mercantil']))
            ->assertOk()
            ->assertJsonFragment(['cnpj' => '12.345.678/0001-95']);

        $this->getJson(route('empresas.buscar', ['q' => '12345678']))
            ->assertOk()
            ->assertJsonFragment(['cnpj' => '12.345.678/0001-95']);

        // Index filters by UF and active regime (closed Simples period should not match active filter)
        $this->get(route('empresas.index', ['id_uf' => $ufBa->id_uf]))
            ->assertOk()
            ->assertSee('Mercantil Sertão Atualizada Ltda');

        $this->get(route('empresas.index', ['id_uf' => $ufBa->id_uf, 'id_regime' => $simples->id_regime]))
            ->assertOk()
            ->assertDontSee('Mercantil Sertão Atualizada Ltda');

        // Dashboard renders mock data & filters cleanly
        $this->get(route('dashboard.show', ['empresa' => $empresa, 'finalidade' => 'Revenda']))
            ->assertOk()
            ->assertSee('Mercantil Sertão Atualizada Ltda')
            ->assertSee('Visualização Demonstrativa');

        // Delete confirmation & destroy cascades tributacao_empresa
        $this->get(route('empresas.confirm-delete', $empresa))->assertOk()->assertSee('Confirmar Exclusão Definitiva');
        $this->delete(route('empresas.destroy', $empresa))->assertRedirect(route('empresas.index'));
        $this->assertDatabaseCount('empresa', 0);
        $this->assertDatabaseCount('tributacao_empresa', 0);
    }
}
