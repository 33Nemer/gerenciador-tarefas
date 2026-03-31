<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

 
class Task extends Model
{
    use HasFactory;

    /**
     * Opcional, mas resolve problemas de conexão: 
     * Define explicitamente o nome da tabela no banco de dados.
     */
    protected $table = 'tasks';
 
    protected $fillable = [
        'user_id',
        'titulo',
        'descricao',
        'status',
        'prioridade',
        'data_entrega',
    ];
 
    protected $casts = [
        'data_entrega' => 'date',
    ];
 
    // ── Relacionamento ───────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    // ── Scopes de filtro ─────────────────────────────────────
    public function scopePendente($query)
    {
        return $query->where('status', 'pendente');
    }
 
    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }
 
    public function scopeConcluida($query)
    {
        return $query->where('status', 'concluida');
    }
 
    public function scopeByStatus($query, $status)
    {
        if ($status && in_array($status, ['pendente', 'em_andamento', 'concluida'])) {
            return $query->where('status', $status);
        }
        return $query;
    }
 
    // ── Acessores de label legível ───────────────────────────
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pendente'     => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluida'    => 'Concluída',
            default        => $this->status,
        };
    }
 
    public function getPrioridadeLabelAttribute(): string
    {
        return match ($this->prioridade) {
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta'  => 'Alta',
            default => $this->prioridade,
        };
    }
 
    // ── Acessores de cor Bootstrap ───────────────────────────
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pendente'     => 'warning',
            'em_andamento' => 'info',
            'concluida'    => 'success',
            default        => 'secondary',
        };
    }
 
    public function getPrioridadeBadgeAttribute(): string
    {
        return match ($this->prioridade) {
            'baixa' => 'success',
            'media' => 'warning',
            'alta'  => 'danger',
            default => 'secondary',
        };
    }
}