@extends('milestones.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">MileStone List</div>
            <div class="card-body">
                <a href="{{ route('milestones.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Milestone</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">SOW ID</th>
                        
                        <th scope="col">MileStone Number</th>
                        
                        <th scope="col">Payment %</th>
                       
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($milestones as $milestone)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $milestone->sow_id }}</td>
                            
                            <td>{{ $milestone->milestone_number }}</td>
                            
                            <td>{{ $milestone->payment_percentage }}</td>
                           
                            <td>{{ $milestone->status }}</td>
                            
                            <td>
                                <form action="{{ route('milestones.destroy', $milestone->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('milestones.show', $milestone->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('milestones.edit', $milestone->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Milestone ?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Milestone Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $milestones->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection