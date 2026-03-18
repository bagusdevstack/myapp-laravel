<div style="padding: 20px; max-width: 400px; margin: auto; background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); font-family: sans-serif;">
    <h3 style="text-align: center;">Todo List v2</h3>

    <div style="margin-top: 20px; margin-bottom: 10px; margin-right:20px;">
        <input type="text"
            wire:model.live="search"
            placeholder="Search..."
            style="width: 100%; padding:10px; border: 1px solid #ddd; border-radius: 5px; outline: none; font-size: 14px;">
    </div>

    @if(!$editingID)
    <form wire:submit.prevent="add" style="display: flex; flex-direction: column; gap: 10px;">
        <div style="display: flex; gap: 10px;">
            <input type="text" wire:model="task" placeholder="Your task?"
                style="flex: 2; padding: 12px; border: 1px solid {{ $errors->has('task') ? '#ef4444' : '#ddd' }}; border-radius: 8px; outline: none; transition: border 0.3s;"
                onfocus="this.style.borderColor='#4f46e5'">

            <input type="date" wire:model="due_date"
                style="flex: 1; padding: 12px; border: 1px solid {{ $errors->has('due_date') ? '#ef4444' : '#ddd' }}; border-radius: 8px; outline: none; color: #6b7280;">

            <button type="submit" style="background: #4f46e5; color: white; border: none; padding: 0 20px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: background 0.3s;"
                onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'">
                Add Task
            </button>
        </div>
        @error('task')
        <span style="color: #ef4444; font-size: 12px; font-weight: 500;">{{ $message }}</span>
        @enderror
        @error('due_date')
        <span style="color: #ef4444; font-size: 12px; font-weight: 500;">{{ $message }}</span>
        @enderror
    </form>
    @endif

    <ul style="margin-top: 20px; padding: 0; list-style: none;">
        @forelse($todos as $todo)
        <li style="padding: 12px; border-bottom: 1px solid #eee; background: {{ $editingID == $todo->id ? '#fef9c3' : '#fff' }}; border-radius: 8px; margin-bottom: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">

            @if($editingID === $todo->id)
            <div>
                <div style="display: flex; gap: 8px;">
                    <input type="text" wire:model="editingTask"
                        style="flex: 2; padding: 8px; border: 1px solid {{ $errors->has('editingTask') ? '#ef4444' : '#ddd' }}; border-radius: 5px;">

                    <input type="date" wire:model="editingDueDate"
                        style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">

                    <button wire:click="update" style="background: #10b981; color: white; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer; font-weight: 600;">Save</button>
                    <button wire:click="cancelEdit" style="background: #6b7280; color: white; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer;">Cancel</button>
                </div>
                @error('editingTask')
                <span style="color: #ef4444; font-size: 11px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            @else
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <span style="color: #1f2937; font-weight: 500; font-size: 15px;">{{ $todo->task }}</span>

                    @if($todo->due_date)
                    <div style="display: flex; align-items: center; color: #6b7280; font-size: 12px; gap: 4px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 14px; height: 14px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <span>{{ \Carbon\Carbon::parse($todo->due_date)->format('d M Y') }}</span>
                    </div>
                    @else
                    <span style="font-size: 11px; color: #d1d5db; font-style: italic;">No schedule set</span>
                    @endif
                </div>

                <div style="display: flex; align-items: center;">
                    <button wire:click="edit({{ $todo->id }})"
                        style="color: #4f46e5; border: none; background: none; cursor: pointer; padding: 5px; margin-right: 5px;"
                        title="Edit Tugas">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>

                    <button wire:click="delete({{ $todo->id }})"
                        wire:confirm="Are you sure want to delete this task?"
                        style="color: #ef4444; border: none; background: none; cursor: pointer; padding: 5px; transition: opacity 0.2s;"
                        onmouseover="this.style.opacity='0.7'"
                        onmouseout="this.style.opacity='1'"
                        title="Delete Task">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </button>
                </div>
            </div>
            @endif

        </li>
        @empty
        <li style="text-align: center; color: #9ca3af; padding: 40px 20px; border: 2px dashed #e5e7eb; border-radius: 10px; margin-top: 10px;">
            @if($search)
            {{-- Tampilan jika hasil pencarian kosong --}}
            <div style="font-size: 24px; margin-bottom: 10px;">🔍</div>
            <p style="margin: 0; font-size: 14px; font-weight: 500;">There are no data.</p>
            @else
            {{-- Tampilan jika database memang kosong --}}
            <div style="font-size: 24px; margin-bottom: 10px;">📝</div>
            <p style="margin: 0; font-size: 14px; font-weight: 500;">There are no tasks yet. Let's add some!</p>
            @endif
        </li>
        @endforelse
    </ul>

    <ul style="margin-top: 10px; padding: 0; list-style: none;">
        @foreach($todos as $todo)
        @endforeach
    </ul>

    <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">

        <button wire:click="prevPage"
            {{ $offset == 0 ? 'disabled' : '' }}
            style="padding: 8px 15px; background: {{ $offset == 0 ? '#cbd5e1' : '#4f46e5' }}; color: white; border: none; border-radius: 5px; cursor: {{ $offset == 0 ? 'not-allowed' : 'pointer' }}; font-weight: 600;">
            &laquo; Prev
        </button>

        <span style="font-size: 14px; color: #4b5563; font-weight: 600; background: #f3f4f6; padding: 5px 15px; border-radius: 20px; border: 1px solid #e5e7eb;">
            Page {{ $this->getCurrentPage() }} of {{ $this->getTotalPages() > 0 ? $this->getTotalPages() : 1 }}
        </span>

        <button wire:click="nextPage"
            {{ ($offset + $limit) >= $totalData ? 'disabled' : '' }}
            style="padding: 8px 15px; background: {{ ($offset + $limit) >= $totalData ? '#cbd5e1' : '#4f46e5' }}; color: white; border: none; border-radius: 5px; cursor: {{ ($offset + $limit) >= $totalData ? 'not-allowed' : 'pointer' }}; font-weight: 600;">
            Next &raquo;
        </button>
    </div>
</div>