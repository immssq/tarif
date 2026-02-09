<div class="card">
    <div class="card-header">Import Komoditi via Excel</div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('commodity.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <input type="file" name="file_excel" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Upload & Simpan ke DB</button>
        </form>
    </div>
</div>
