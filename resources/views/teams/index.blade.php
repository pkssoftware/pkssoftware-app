@extends('teams.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Team Payment List</div>
            <div class="card-body">
                <a href="{{ route('teams.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Team</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">ID#</th>
                        <th scope="col">Team Name</th>
                        <th scope="col">Payment Date</th>
                        <th scope="col">Paid Amount</th>
                        <th scope="col">Charges Amount</th>
                        <th scope="col">GST Rate</th>
                        <th scope="col">GST Amount</th>
                        <th scope="col">Invoice Amount</th>
                        <th scope="col">Balance Amount</th>
                                           
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($teams as $team)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $team->id }}</td>
                            <td>{{ $team->team_name }}</td>
                            <td>{{ $team->payment_date }}</td>
                            <td>{{ $team->paid_amount }}</td>
                            <td>{{ $team->charges_amount }}</td>
                            <td>{{ $team->gst_rate }}</td>
                            <td>{{ $team->gst_amount }}</td>
                            <td>{{ $team->invoice_amount }}</td>
                            <td>{{ $team->balance_amount }}</td>
                            
                            <td>
                                <form action="{{ route('teams.destroy', $team->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('teams.show', $team->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Team?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Teams Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $teams->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection
