<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Todo;

class TodoList extends Component
{
    public $task = '';
    public $editingID = null; // Menyimpan ID yang sedang diedit
    public $editingTask = ''; // Menyimpan teks baru saat edit

    public function add()
    {
        $this->validate(['task' => 'required|min:2']);
        Todo::create(['task' => $this->task]);
        $this->reset('task');
    }

    // Fungsi untuk memicu mode edit
    public function edit($id)
    {
        $this->editingID = $id;
        $this->editingTask = Todo::find($id)->task;
    }

    // Fungsi untuk menyimpan perubahan
    public function update()
    {
        $this->validate(['editingTask' => 'required|min:2']);

        $todo = Todo::find($this->editingID);
        $todo->update([
            'task' => $this->editingTask
        ]);

        $this->cancelEdit(); // Keluar dari mode edit
    }

    public function cancelEdit()
    {
        $this->reset('editingID', 'editingTask');
    }

    public function delete($id)
    {
        Todo::find($id)->delete();
    }

    public function render()
    {
        return view('livewire.todo-list', [
            'todos' => Todo::latest()->get()
        ]);
    }
}
