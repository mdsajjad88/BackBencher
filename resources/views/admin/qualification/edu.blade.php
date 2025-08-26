@extends('admin.layouts.admin')

@section('content')
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Education Records</h4>
                <a href="{{ route('admin.qualification.create') }}">
                    <button type="button" class="btn btn-primary btn-fw">Add New</button>
                </a>

                <table class="table table-bordered" id="educationTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Association</th>
                            <th>Description</th>
                            <th>From / To</th>
                            <th>Manage</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        $(function() {
            $('#educationTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.qualification.edu') }}",
                columns: [
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'association',
                        name: 'association'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: null,
                        name: 'from',
                        render: function(data, type, row) {
                            return row.from + ' - ' + row.to;
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
    </script>
@endsection
