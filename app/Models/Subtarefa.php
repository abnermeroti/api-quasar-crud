<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subtarefa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'tarefa_id',
        'feito',
        'data_hora_feito'
    ];

    public function tarefas()
    {
        return $this->hasMany(Tarefa::class);
    }
}
