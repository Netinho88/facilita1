<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyCategory;
use App\Models\CompanyProduct;
use App\Models\FacilitaVida\Hospital;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CompanyDemoSeeder::class,
            NeedySeeder::class,
        ]);

        $demoUsers = [
            [
                'name' => 'Cliente Demo Facilita',
                'email' => 'cliente.demo@facilita.test',
                'type' => 'user',
                'account_type' => 'user',
            ],
            [
                'name' => 'Vendedor Marketplace',
                'email' => 'seller.market@facilita.test',
                'type' => 'company',
                'account_type' => 'company',
                'company_name' => 'Mercado Express Luanda',
                'category' => 'Supermercado',
                'nif' => '750000001',
            ],
            [
                'name' => 'Operador Hospital Demo',
                'email' => 'hospital.demo@facilita.test',
                'type' => 'hospital',
                'account_type' => 'hospital',
                'nif' => '750000002',
            ],
            [
                'name' => 'Consultor Facilita Vida',
                'email' => 'consultor.facilita@facilita.test',
                'type' => 'user',
                'account_type' => 'user',
            ],
        ];

        $createdUsers = [];
        foreach ($demoUsers as $data) {
            $payload = array_merge([
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ], $data);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $payload
            );

            $createdUsers[$data['email']] = $user;
        }

        $this->seedDemoCompany($createdUsers['seller.market@facilita.test'] ?? null);
        $this->seedDemoHospital($createdUsers['hospital.demo@facilita.test'] ?? null);
    }

    private function seedDemoCompany(?User $owner): void
    {
        if (!$owner) {
            return;
        }

        $category = CompanyCategory::firstOrCreate(
            ['name' => $owner->category ?? 'Supermercado'],
            ['type' => 'empresa']
        );

        $company = Company::updateOrCreate(
            ['user_id' => $owner->id],
            [
                'company_name' => $owner->company_name ?? 'Mercado Express Luanda',
                'nif' => $owner->nif ?? '750000001',
                'company_category_id' => $category->id,
                'description' => 'Empresa demo para validar o fluxo de marketplace.',
                'business_phone' => '+244930000100',
                'business_email' => $owner->email,
                'address' => 'Av. Comandante Gika, 100',
                'province' => 'Luanda',
                'municipality' => 'Samba',
                'status' => 'active',
                'plan' => 'premium',
            ]
        );

        $products = [
            [
                'name' => 'Cabaz Familiar Essencial',
                'description' => 'Pacote com produtos básicos para uma semana.',
                'price' => 18500,
                'stock' => 25,
            ],
            [
                'name' => 'Kit Frescos Luanda',
                'description' => 'Frutas e legumes selecionados de produtores locais.',
                'price' => 9500,
                'stock' => 18,
            ],
            [
                'name' => 'Pack Bebidas Tropicais',
                'description' => 'Sumos e águas premium para eventos.',
                'price' => 7200,
                'stock' => 32,
            ],
        ];

        foreach ($products as $product) {
            CompanyProduct::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'name' => $product['name'],
                ],
                [
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'is_active' => true,
                    'entrega_disponivel' => true,
                    'taxa_entrega_base' => 1500,
                ]
            );
        }
    }

    private function seedDemoHospital(?User $operator): void
    {
        if (!$operator) {
            return;
        }

        $adminId = User::where('is_admin', true)->value('id');

        Hospital::updateOrCreate(
            ['user_id' => $operator->id],
            [
                'nome_oficial' => 'Hospital Geral Demo',
                'tipo' => 'publico',
                'nif' => '750000002',
                'licenca_path' => 'storage/licenses/hospital-demo.pdf',
                'email_institucional' => 'contato@hospitaldemo.co.ao',
                'telefone_institucional' => '+244922000200',
                'provincia' => 'Luanda',
                'municipio' => 'Viana',
                'bairro' => '1º de Maio',
                'endereco' => 'Rua Principal do Zango, KM 15',
                'latitude' => -8.9221200,
                'longitude' => 13.2684300,
                'horario_funcionamento' => '08h - 21h',
                'atendimento_24h' => true,
                'aceita_seguro' => true,
                'descricao_institucional' => 'Hospital criado para validar o módulo Facilita Vida.',
                'status' => 'aprovado',
                'teleconsulta_ativa' => true,
                'teleconsulta_preco' => 6500,
                'teleconsulta_duracao_minutos' => 30,
                'teleconsulta_video_provider' => 'jitsi',
                'verificado_em' => now(),
                'aprovado_por' => $adminId,
            ]
        );
    }
}
