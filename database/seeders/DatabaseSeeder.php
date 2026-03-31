?php
 
namespace Database\Seeders;
 
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuário de demonstração
        $user = User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@gerenciador.com',
            'password' => Hash::make('123456'),
        ]);
 
        // Tarefas de exemplo
        $tasks = [
            [
                'titulo'       => 'Configurar ambiente Laravel',
                'descricao'    => 'Instalar PHP, Composer e configurar o .env do projeto.',
                'status'       => 'concluida',
                'prioridade'   => 'alta',
                'data_entrega' => now()->subDays(3)->toDateString(),
            ],
            [
                'titulo'       => 'Criar migrations e models',
                'descricao'    => 'Criar as tabelas users e tasks com todos os campos necessários.',
                'status'       => 'concluida',
                'prioridade'   => 'alta',
                'data_entrega' => now()->subDays(2)->toDateString(),
            ],
            [
                'titulo'       => 'Implementar autenticação',
                'descricao'    => 'Telas de login, cadastro e logout com validação.',
                'status'       => 'em_andamento',
                'prioridade'   => 'alta',
                'data_entrega' => now()->addDay()->toDateString(),
            ],
            [
                'titulo'       => 'Desenvolver CRUD de tarefas',
                'descricao'    => 'Controller, rotas e views para criar, listar, editar e excluir tarefas.',
                'status'       => 'em_andamento',
                'prioridade'   => 'alta',
                'data_entrega' => now()->addDays(2)->toDateString(),
            ],
            [
                'titulo'       => 'Adicionar filtro por status',
                'descricao'    => 'Botões na sidebar para filtrar tarefas por status.',
                'status'       => 'pendente',
                'prioridade'   => 'media',
                'data_entrega' => now()->addDays(3)->toDateString(),
            ],
            [
                'titulo'       => 'Escrever documentação do projeto',
                'descricao'    => 'README com instruções de instalação e uso.',
                'status'       => 'pendente',
                'prioridade'   => 'baixa',
                'data_entrega' => now()->addDays(5)->toDateString(),
            ],
        ];
 
        foreach ($tasks as $task) {
            $user->tasks()->create($task);
        }
    }
}
