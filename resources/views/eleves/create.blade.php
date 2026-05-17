<div>
    <h2>Ajouter un eleve </h2>
    <form action="{{ route('eleves.store') }}" method="POST">
        @csrf
        
        ID : <input type="text" name="id"><br>
        nom : <input type="text" name="nom"><br>
        prenom : <input type="text" name="prenom"><br>
        ID club : <select name="club_id">
            @foreach ($clubs as $club )
                <option value="{{ $club->id }}">{{$club->id}} {{$club->nom}}</option>
            @endforeach
        </select>
        <button type="submit">Ajouter</button>
        <a href="{{ route('eleves.index') }}">Annuler</a>
    </form>
</div>
