<div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <h1>List eleves : </h1>
    <table>
        <tr>
            <th>ID</th>
            <th>nom</th>
            <th>prenom</th>
            <th>club id</th>
            <th>actions</th>
        </tr>
        @foreach ($eleves as $eleve )
            <tr>
                <td> {{ $eleve->id }} </td>
                <td> {{ $eleve->nom }} </td>
                <td> {{ $eleve->prenom }} </td>
                <td> {{ $eleve->club_id }} </td>
                <td> 
                    <a href="{{ route('eleves.edit', $eleve->id) }}">Modifier</a>
                    <form action="{{ route('eleves.destroy', $eleve->id) }}">
                        @csrf
                        <button type="submit">Supprimer</button>
                    </form>
                    <a href="{{ route('eleves.show', $eleve->id) }}">>></a>
                 </td>
            </tr>
        @endforeach
    </table>
</div>