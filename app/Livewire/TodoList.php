<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Todo;

class TodoList extends Component
{
    public $task = '';
    public $editingID = null;
    public $editingTask = '';
    public $editingDueDate;
    public $search = '';
    public $due_date = '';

    public $offset = 0; // skip 0
    public $limit = 8; // Take 8

    public function getCurrentPage()
    {
        return ($this->offset / $this->limit) + 1;
    }

    public function getTotalPages()
    {
        // Count Page
        return ceil(Todo::where('task', 'like', '%' . $this->search . '%')->count() / $this->limit);
    }

    // Next Pagination
    public function nextPage()
    {
        $this->offset += $this->limit;
    }

    // Prev pagination
    public function prevPage()
    {
        if ($this->offset >= $this->limit) {
            $this->offset -= $this->limit;
        }
    }

    // Reset offset
    public function updatedSearch()
    {
        $this->offset = 0;
    }

    //Add New Task
    public function add()
    {

        $this->validate([
            'task' => 'required|min:2|unique:todos,task',
            'due_date' => 'nullable|date'
        ]);

        Todo::create([
            'task' => $this->task,
            'due_date' => $this->due_date ?: null
        ]);

        $this->reset(['task', 'due_date']);

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Task has successfully added!'
        ]);
    }

    //Edit Mode
    public function edit($id)
    {
        $todo = Todo::find($id);
        $this->editingID = $id;
        $this->editingTask = Todo::find($id)->task;
        $this->editingDueDate = $todo->due_date;
    }

    // Update
    public function update()
    {
        $this->validate(['editingTask' => 'required|min:2']);

        $todo = Todo::find($this->editingID);
        $todo->update([
            'task' => $this->editingTask,
            'due_date' => $this->editingDueDate ?: null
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
        $query = Todo::where('task', 'like', '%' . $this->search . '%')
            ->orderBy('task', 'asc');
        $totalData = $query->count();

        return view('livewire.todo-list', [
            'todos' => $query->skip($this->offset)->take($this->limit)->get(),
            'totalData' => $totalData,
        ]);
    }
}
