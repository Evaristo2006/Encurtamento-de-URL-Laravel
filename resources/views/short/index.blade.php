
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Encurtador de URL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css')}}">
</head>
<body class="bg-dark text-white p-5">
    <form action="{{ route('short.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="url_container">
                <h2 >Encurtador de URL😎</h2>
                <input type="url" name="original_Url" class="form-control" placeholder="Cole sua URL aqui" required> <br>
                <button type="submit" class="btn_busca">Encurtar</button>
            </div>
        </form>
    <div class="container">


        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($urls->count())
            <table class="table table-dark table-bordered" border="1">
                <thead>
                    <tr>
                        <th>Original</th>
                        <th>Encurtada</th>
                        <th>Criada</th>
                        <th>Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($urls as $url)
                        <tr>
                            <td>{{ $url->original_Url }}</td>
                            <td>
                                <a href="{{ url($url->short_code) }}" class="text-info" target="_blank">
                                    {{ url($url->short_code) }}
                                </a>
                            </td>
                            <td>{{ $url->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <form action=" {{ route('short.destroy', $url->id)}}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick=" return confirm('tem certeza?')">🗑</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Nenhuma URL encurtada ainda.</p>
        @endif
    </div>
    {{ $urls-> onEachSide(1)->links('pagination::bootstrap-4') }}
</body>
</html>
