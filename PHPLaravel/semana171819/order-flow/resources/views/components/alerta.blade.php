@if (session('sucesso'))
    <div style="
        background-color: #d1fae5;
        color: #065f46;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    ">
        {{ session('sucesso') }}
    </div>
@endif

@if (session('erro'))
    <div style="
        background-color: #fee2e2;
        color: #991b1b;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    ">
        {{ session('erro') }}
    </div>
@endif