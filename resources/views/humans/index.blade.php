@extends('layout-amber')

@section('title', 'Tous les humains')

@section('content')
<div class="human-list">
    <div class="list-header">
        <div>
            <h1>Registre des proies</h1>
            <p class="form-subtitle">{{ $humans->count() }} humains au garde-manger. Les dragons attendent.</p>
        </div>
        <a href="/humans/create" class="human-btn">Ajouter un humain</a>
    </div>

    <div class="table-wrap">
        <table class="human-table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Embonpoint</th>
                    <th>Date naissance</th>
                </tr>
            </thead>
            <tbody>
                @foreach($humans as $human)
                    <tr>
                        <td class="cell-id">{{ $human->id }}</td>
                        <td><a href="/humans/{{ $human->id }}" class="human-name">{{ $human->name }}</a></td>
                        <td>
                            <div class="fat-gauge" style="--fat: {{ min(max($human->fatness * 100, 0), 100) }}">
                                <span>{{ $human->fatness * 100 }}%</span>
                            </div>
                        </td>
                        <td>{{ $human->born_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
    {{ $humans->links() }}
@endsection
