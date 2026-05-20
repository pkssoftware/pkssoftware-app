@extends('statements.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Statements Of Work List</div>
            <div class="card-body">
                <a href="{{ route('statements.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Statement</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">Customer ID</th>
                        <th scope="col">Proposal ID</th>
                        <th scope="col">Proposal Date</th>
                        <th scope="col">SOW Date</th>
                        <th scope="col">Deployment Date</th>
                        <th scope="col">Completion Date</th>
                        <th scope="col">Product ID</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Unit</th>
                        <th scope="col">Project Cost</th>
                        <th scope="col">GST Rate</th>
                        <th scope="col">GST Value</th>
                        <th scope="col">Total Cost</th>
                        <th scope="col">Completion Time</th>
                        <th scope="col">Payment Terms</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($statements as $statement)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                             <td>{{ $statement->id }}</td>
                            <td>{{ $statement->customer_id }}</td>
                             <td>{{ $statement->proposal_id }}</td>
                            <td>{{ $statement->proposal_date }}</td>
                            <td>{{ $statement->sow_date }}</td>
                            <td>{{ $statement->project_deployment_date }}</td>
                            <td>{{ $statement->project_completion_date }}</td>
                            <td>{{ $statement->product_id }}</td>
                            <td>{{ $statement->quantity }}</td>
                            <td>{{ $statement->unit }}</td>
                            <td>{{ $statement->project_cost }}</td>
                            <td>{{ $statement->gst_rate }}</td>
                            <td>{{ $statement->gst_value }}</td>
                            <td>{{ $statement->total_cost }}</td>
                            <td>{{ $statement->completion_time }}</td>
                            <td>{{ $statement->payment_terms }}</td>
                            <td>{{ $statement->status }}</td>
                            
                            
                            <td>
                                <form action="{{ route('statements.destroy', $statement->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('statements.show', $statement->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('statements.edit', $statement->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Proposal ?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Statement Of Work Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $statements->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection