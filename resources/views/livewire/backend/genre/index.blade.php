<div>
    @if ($showForm)
        <form wire:submit="save">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" wire:model.lazy="name" class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" wire:model="slug" class="form-control @error('slug') is-invalid @enderror">
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">
                {{ $uuid ? 'Update' : 'Create' }}
            </button>
            <button type="button" class="btn btn-secondary" wire:click="backToTable">Cancel</button>
        </form>
        
    @else
        <a href="#" wire:click="create" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Create Genre
    </a>

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Slug</th>
                <th width="15%">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($genre as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->slug }}</td>
                    <td class="text-center">
                        <button wire:click="edit('{{ $item->uuid }}')" class="btn btn-success"><i class="fas fa-edit"></i> Edit</button>

                        <button wire:click="delete('{{ $item->uuid }}')" onclick="return confirm('Are you sure?')" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
                    </td>
                </tr>
            
            @endforeach
        </tbody>
    </table>
    @endif
</div>