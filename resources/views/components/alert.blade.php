@if (session('success'))
    <div class="card" style="border-left: 4px solid #12664f;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="card" style="border-left: 4px solid #b42318;">
        <strong>Vui lòng sửa các lỗi sau:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
