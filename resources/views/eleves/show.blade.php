<div>
    <table>
        <tr>
            <th>ID :</th>
            <th>nom :</th>
            <th>prenom :</th>
            <th>ID club :</th>
        </tr>
        <tr>
            <td>{{$eleve->id}}</td>
            <td>{{$eleve->nom}}</td>
            <td>{{$eleve->prenom}}</td>
            <td>{{$eleve->club_id}}</td>
        </tr>
    </table>
    <h1>Liste des Activites : </h1>
    <table>
        <tr>
            <th>ID</th>
            <th>description</th>
            <th>date debut</th>
            <th>nombre de jours</th>
        </tr>
        @foreach ($eleve->activites as $activite )
            <tr>
                <td>{{$activite->id}}</td>
                <td>{{$activite->description}}</td>
                <td>{{$activite->dateDebut}}</td>
                <td>{{$activite->nombreJours}}</td>
            </tr>
        @endforeach
    </table>
</div>
