@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')
<style>
  .uper {
    margin-top: 40px;
  }
</style>
    <div class="container uper">
        <div class="row justify-content-center">
            <div class="col-md-12">

                @if(session()->get('success'))
                    <div class="alert alert-success">
                    {{ session()->get('success') }}
                    </div><br />
                @endif

                @if($medicines->count())
                    <div class="d-flex flex-row-reverse mb-1">
                        <a class="btn btn-primary" href="{{ route('medicines.create') }}">Add Medicine</a>
                    </div>
                    <table class="table table-striped text-center">
                        <thead>
                            <tr>
                                <td>Name</td>
                                <td>Generic Name</td>
                                <td>Effects</td>
                                <td>Prescribed</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($medicines as $medicine)
                            <tr>
                                <td>{{$medicine->name}}</td>
                                <td>{{$medicine->generic_name}}</td>
                                <td>{{$medicine->effects}}</td>

                                @if ($medicine->is_prescribed == 0)
                                    <td>Not Prescribed</td>
                                @else
                                    <td>Prescribed</td>
                                @endif

                                <td>
                                    <a href="{{ route('medicines.edit', $medicine->id)}}" class="btn btn-primary">Edit</a>
                                    <a href="{{ route('medicines.show', $medicine->id)}}" class="btn btn-primary">Show</a>
                                    <form class="d-inline" action="{{ route('medicines.destroy', $medicine->id)}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center">
                        <h1>No Medicine</h1>
                        <a class="btn btn-primary" href="{{ route('medicines.create') }}">Add Medicine</a>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
