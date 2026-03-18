<div style="padding: 20px; max-width: 400px; margin: auto; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); font-family: sans-serif;">
    <h3 style="text-align: center;">Todo List v2 (With Validation)</h3>

    @if(!$editingID)
    <div style="margin-bottom: 20px;">
        <form wire:submit.prevent="add" style="display: flex; gap: 10px;">
            <input type="text" wire:model="task" placeholder="Your Task?"
                style="flex: 1; padding: 10px; border: 1px solid {{ $errors->has('task') ? 'red' : '#ddd' }}; border-radius: 5px;">
            <button type="submit" style="background: #4f46e5; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer;">
                Add New Task
            </button>
        </form>
        @error('task')
        <span style="color: red; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
        @enderror
    </div>
    @endif

    <ul style="margin-top: 20px; padding: 0; list-style: none;">
        @foreach($todos as $todo)
        <li style="padding: 10px; border-bottom: 1px solid #eee; background: {{ $editingID == $todo->id ? '#fef9c3' : 'transparent' }}; border-radius: 5px; margin-bottom: 5px;">

            @if($editingID === $todo->id)
            <div>
                <div style="display: flex; gap: 5px;">
                    <input type="text" wire:model="editingTask"
                        style="flex: 1; padding: 5px; border: 1px solid {{ $errors->has('editingTask') ? 'red' : '#ccc' }};">
                    <button wire:click="update" style="background: green; color: white; border: none; padding: 5px; border-radius: 3px; cursor: pointer;">Save</button>
                    <button wire:click="cancelEdit" style="background: gray; color: white; border: none; padding: 5px; border-radius: 3px; cursor: pointer;">Cancel</button>
                </div>
                @error('editingTask')
                <span style="color: red; font-size: 11px; display: block; margin-top: 3px;">{{ $message }}</span>
                @enderror
            </div>
            @else
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span>{{ $todo->task }}</span>
                <div>
                    <button wire:click="edit({{ $todo->id }})" style="color: #4f46e5; border: none; background: none; cursor: pointer; margin-right: 10px;">Edit</button>
                    <button wire:click="delete({{ $todo->id }})" style="color: #ef4444; border: none; background: none; cursor: pointer; font-weight: bold;">X</button>
                </div>
            </div>
            @endif

        </li>
        @endforeach
    </ul>
</div>