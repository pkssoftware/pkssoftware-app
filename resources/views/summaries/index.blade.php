@extends('summaries.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Invoice Summary List</div>
            <div class="card-body">
                <a href="{{ route('summaries.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Payment</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">ID#</th>
                        <th scope="col">Invoice Number</th>
                        <th scope="col">Invoice Date</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Billable Amount</th>
                        <th scope="col">GST Rate</th>
                        <th scope="col">GST Amount</th> 
                        <th scope="col">Invoice Amount</th>
                        <th scope="col">Received Amount</th>
                        <th scope="col">Balance Amount</th>
                        <th scope="col">Expense Amount</th>
                        <th scope="col">Profit Amount</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($summaries as $summary)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $summary->id }}</td>
                            <td>{{ $summary->invoice_number }}</td>
                            <td>{{ $summary->invoice_date }}</td>
                            <td>{{ $summary->customer_name }}</td>
                            <td>{{ $summary->billable_amount }}</td>
                            <td>{{ $summary->gst_rate }}</td>
                            <td>{{ $summary->gst_amount }}</td>
                            <td>{{ $summary->invoice_amount }}</td>
                            <td>{{ $summary->received_amount }}</td>
                            <td>{{ $summary->balance_amount }}</td>
                            <td>{{ $summary->expense_amount }}</td>
                            <td>{{ $summary->profit_amount }}</td>
                            
                            <td>
                                <form action="{{ route('summaries.destroy', $summary->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('summaries.show', $summary->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('summaries.edit', $summary->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Payment?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Invoice Summaries Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $summaries->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection
