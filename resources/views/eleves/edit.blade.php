<div>
    <form action="{{ route('eleves.update', $eleve) }}" method="POST">
        @csrf
        @method('PUT')
        id : <input type="text" name="id" value="{{ $eleve->id }}" readonly><br>
        nom : <input type="text" name="nom" value="{{ $eleve->nom }}"><br>
        prenom : <input type="text" name="prenom" value="{{ $eleve->prenom }}"> <br>
        id_club :
         <select name="club_id" >
            @foreach ( $clubs as $club )

                    <option value="{{ $club->id }}" {{ $club->id == $eleve->club_id ? 'selected' : '' }} >
                        {{$club->id}} {{$club->nom}}
                    </option>
                
            @endforeach
        </select>
        <button type="submit">Modifier</button>
        <a href="{{ route('eleves.indexπ') }}">Annuler</a>
    </form>
    
</div>
