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
        @php

    $nbrJours = 0;

@endphp
        @foreach ($eleve->activites as $activite )
            <tr>
                <td>{{$activite->id}}</td>
                <td>{{$activite->description}}</td>
                <td>{{$activite->dateDebut}}</td>
                <td>{{$activite->nombreJours}}</td>
            </tr>
           @php
               $nbrJours += $activite->nombreJours
           @endphp
        @endforeach
        
    </table>
    Nombre total de jours :{{$nbrJours }}
</div>
