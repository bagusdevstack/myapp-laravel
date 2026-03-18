<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Todo;

class TodoList extends Component
{
    public $task = '';
    public $editingID = null;
    public $editingTask = '';
    //Add New Task
    public function add()
    {
        $this->validate(['task' => 'required|min:2']);
        Todo::create(['task' => $this->task]);
        $this->reset('task');

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Task has successfully added!'
        ]);
    }

    //Edit Mode
    public function edit($id)
    {
        $this->editingID = $id;
        $this->editingTask = Todo::find($id)->task;
    }

    // Update
    public function update()
    {
        $this->validate(['editingTask' => 'required|min:2']);

        $todo = Todo::find($this->editingID);
        $todo->update([
            'task' => $this->editingTask
        ]);

        $this->cancelEdit();

        $this->dispatch('toast', [
            'type' => 'info',
            'message' => 'Task has successfully updated!'
        ]);
    }

    public function cancelEdit()
    {
        $this->reset('editingID', 'editingTask');
    }

    // Delete
    public function delete($id)
    {
        Todo::find($id)->delete();

        $this->dispatch('toast', [
            'type' => 'error',
            'message' => 'Task has successfully deleted!'
        ]);
    }

    public function render()
    {
        return view('livewire.todo-list', [
            'todos' => Todo::latest()->get()
        ]);
    }
}
