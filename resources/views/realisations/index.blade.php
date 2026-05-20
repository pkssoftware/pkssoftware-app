@extends('realisations.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Realisations List</div>
            <div class="card-body">
                <a href="{{ route('realisations.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Payment</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">ID#</th>
                        <th scope="col">Invoice Number</th>
                        <th scope="col">Invoice Date</th>
                        <th scope="col">Invoice Amount</th>
                        <th scope="col">Received Amount</th>
                        <th scope="col">Balance Amount</th>
                        <th scope="col">Received Date</th>
                        <th scope="col">Reference Number</th>
                        <th scope="col">Payment Mode</th>
                    
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($realisations as $realisation)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $realisation->id }}</td>
                            <td>{{ $realisation->invoice_number }}</td>
                            <td>{{ $realisation->invoice_date }}</td>
                            <td>{{ $realisation->invoice_amount }}</td>
                            <td>{{ $realisation->received_amount }}</td>
                            <td>{{ $realisation->balance_amount }}</td>
                            <td>{{ $realisation->received_date }}</td>
                            <td>{{ $realisation->reference_number }}</td>
                            <td>{{ $realisation->payment_mode }}</td>
                            <td>
                                <form action="{{ route('realisations.destroy', $realisation->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('realisations.show', $realisation->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('realisations.edit', $realisation->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Payment?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Realisations Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $realisations->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection
