<?php
 
namespace App\Http\Controllers;
 
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 
class TaskController extends Controller
{
    /**
     * Lista as tarefas do usuário logado com filtro opcional por status.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
 
        $tasks = Auth::user()
            ->tasks()
            ->byStatus($status)
            ->orderByRaw("FIELD(prioridade, 'alta', 'media', 'baixa')")
            ->orderBy('data_entrega')
            ->get();
 
        $counts = [
            'total'        => Auth::user()->tasks()->count(),
            'pendente'     => Auth::user()->tasks()->pendente()->count(),
            'em_andamento' => Auth::user()->tasks()->emAndamento()->count(),
            'concluida'    => Auth::user()->tasks()->concluida()->count(),
        ];
 
        return view('tasks.index', compact('tasks', 'status', 'counts'));
    }
 
    /**
     * Exibe formulário de criação.
     */
    public function create()
    {
        return view('tasks.create');
    }
 
    /**
     * Salva nova tarefa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'       => 'required|string|max:255',
            'descricao'    => 'nullable|string|max:2000',
            'status'       => 'required|in:pendente,em_andamento,concluida',
            'prioridade'   => 'required|in:baixa,media,alta',
            'data_entrega' => 'nullable|date',
        ], [
            'titulo.required'    => 'O título é obrigatório.',
            'status.required'    => 'Selecione um status.',
            'prioridade.required'=> 'Selecione a prioridade.',
        ]);
 
        Auth::user()->tasks()->create($validated);
 
        return redirect()->route('tasks.index')->with('success', 'Tarefa criada com sucesso!');
    }
 
    /**
     * Exibe detalhes de uma tarefa.
     */
    public function show(Task $task)
    {
        $this->checkTaskOwner($task);
        return view('tasks.show', compact('task'));
    }
 
    /**
     * Exibe formulário de edição.
     */
    public function edit(Task $task)
    {
        $this->checkTaskOwner($task);
        return view('tasks.edit', compact('task'));
    }
 
    /**
     * Atualiza a tarefa.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize($task);
 
        $validated = $request->validate([
            'titulo'       => 'required|string|max:255',
            'descricao'    => 'nullable|string|max:2000',
            'status'       => 'required|in:pendente,em_andamento,concluida',
            'prioridade'   => 'required|in:baixa,media,alta',
            'data_entrega' => 'nullable|date',
        ], [
            'titulo.required'    => 'O título é obrigatório.',
            'status.required'    => 'Selecione um status.',
            'prioridade.required'=> 'Selecione a prioridade.',
        ]);
 
        $task->update($validated);
 
        return redirect()->route('tasks.index')->with('success', 'Tarefa atualizada com sucesso!');
    }
 
    /**
     * Exclui a tarefa.
     */
    public function destroy(Task $task)
    {
        $this->checkTaskOwner($task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tarefa excluída.');
    }
 
    /**
     * Alterna status entre concluída e pendente.
     */
    public function toggleStatus(Task $task)
    {
        $this->checkTaskOwner($task);
        $task->status = $task->status === 'concluida' ? 'pendente' : 'concluida';
        $task->save();
 
        return redirect()->back()->with('success',
            $task->status === 'concluida' ? 'Tarefa marcada como concluída!' : 'Tarefa reaberta!'
        );
    }
 
    /**
     * Garante que a tarefa pertence ao usuário logado.
     */
    public function checkTaskOwner(Task $task): void
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
    }
}