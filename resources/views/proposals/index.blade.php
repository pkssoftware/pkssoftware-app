@extends('proposals.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Proposal List</div>
            <div class="card-body">
                <a href="{{ route('proposals.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Proposal</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">Proposal ID</th>
                        <th scope="col">Customer ID</th>
                                                <th scope="col">Proposal Date</th>
                        <th scope="col">Product ID</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Unit</th>
                        <th scope="col">Unit Price</th>
                        <th scope="col">Total Price</th>
                        <th scope="col">Validity</th>
                        <th scope="col">Completion Time</th>
                        <th scope="col">Payment Terms</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($proposals as $proposal)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                             <td>{{ $proposal->id }}</td>
                            <td>{{ $proposal->customer_id }}</td>
                           
                            <td>{{ $proposal->proposal_date }}</td>
                            <td>{{ $proposal->product_id }}</td>
                            <td>{{ $proposal->quantity }}</td>
                            <td>{{ $proposal->unit }}</td>
                            <td>{{ $proposal->unit_price }}</td>
                            <td>{{ $proposal->total_price }}</td>
                            <td>{{ $proposal->validity }}</td>
                            <td>{{ $proposal->completion_time }}</td>
                            <td>{{ $proposal->payment_terms }}</td>
                            <td>{{ $proposal->status }}</td>
                            
                            <td>
                                <form action="{{ route('proposals.destroy', $proposal->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('proposals.show', $proposal->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('proposals.edit', $proposal->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Proposal ?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Proposal Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $proposals->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection