<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class='container'>
            <h2>Leads List</h2>
            <!-- @if(Auth::user()->role==1) -->
            @can('create', App\Models\Lead::class)
                <div class='mb-3 text-end'>
                    <a href="javascript:void(0);" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#add_leads_modal">Add Task</a>
                </div>
            @endcan
            <!-- @endif -->
            @if(Auth::user()->role==1)
                <div class='mb-3'>
                    <label for='descr'>Assigned Agent</label>
                    <select class='form-control' name='assigned_to_filter' id='assigned_to_filter'>
                        <option value=''>Select</option>
                        @if(!empty($agents))
                            @foreach($agents as $agent)
                                <option value='{{ $agent->id }}'>{{ $agent->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            @endif
            <div class='mb-3'>
                <label for='descr'>Date</label>
                <input type='text' name='filter_by_date' id='filter_by_date' class='form-control'>
            </div>

            <table class="table table-bordered" id="leads-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="add_leads_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="add_lead_form" method='post'>
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id='add_lead_err' class="alert alert-danger d-none mb-2">
                        
                        </div>
                        <div id='add_lead_success' class="alert alert-success d-none mb-2">
                            
                        </div>
                        <div class='mb-3'>
                            <label for='title'>Name</label>
                            <input type='text' name='lead_name' id='lead_name' class='form-control'>
                        </div>
                        <div class='mb-3'>
                            <label for='descr'>Email</label>
                            <input type='text' name='lead_email' id='lead_email' class='form-control'>
                        </div>
                        <div class='mb-3'>
                            <label for='descr'>phone</label>
                            <input type='text' name='lead_phone' id='lead_phone' class='form-control'>
                        </div>
                        <div class='mb-3'>
                            <label for='descr'>Company</label>
                            <input type='text' name='lead_company' id='lead_company' class='form-control'>
                        </div>
                        <div class='mb-3'>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name='lead_status'>
                                <label class="form-check-label" for="flexCheckDefault">
                                    Active
                                </label>
                            </div>
                        </div>
                        <div class='mb-3'>
                            <label for='descr'>Assigned Agent</label>
                            <select class='form-control' name='assigned_to' id='assigned_to'>
                                <option value=''>Select</option>
                                @if(!empty($agents))
                                    @foreach($agents as $agent)
                                        <option value='{{ $agent->id }}'>{{ $agent->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type='hidden' name='lead_id' id='lead_id'>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name='add_lead_btn' class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
<script>
    $(function () {
        var token = $('meta[name="csrf-token"]').attr('content');
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': token
            }
        });

        var table = $('#leads-table').DataTable({
            processing: true,
            serverSide: true,
            // ajax: "{{ route('dashboard') }}",
            ajax:{
                url: '{{ route("dashboard") }}',
                data: function (d) {
                    d.assigned_to = $('#assigned_to_filter').val(); 
                    d.start_date = $('#filter_by_date').data('daterangepicker') ? $('#filter_by_date').data('daterangepicker').startDate.format('YYYY-MM-DD') : '';
                    d.end_date = $('#filter_by_date').data('daterangepicker') ? $('#filter_by_date').data('daterangepicker').endDate.format('YYYY-MM-DD') : '';            // Another example
                }
            },
            order: [], 
            // headers: {
            //     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            // },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, sortable:false,searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'action',className:'dt-center', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#assigned_to_filter').on('change', function () {
            $('#leads-table').DataTable().ajax.reload();
        });
    });

    $('#add_lead_form').validate({
        rules: {
            lead_name: {
                required: true
            },
            lead_email: {
                required: true
            },
            lead_phone: {
                required: true
            },
            lead_company: {
                required: true
            },
            assigned_to: {
                required: true
            }
        },
        errorClass: "text-red-500 text-sm mt-1",
        submitHandler:function(){
            $.ajax({
                url: "{{ route('lead.create') }}",
                method: "POST",
                data: $('#add_lead_form').serialize(),
                dataType:'JSON',
                success: function(response) {
                    if(response.success)
                    {
                        $('#leads-table').DataTable().ajax.reload(); // reload DataTable
                        $('#add_lead_form')[0].reset(); // clear form
                        jQuery('#add_lead_success').html(response.msg);
                        jQuery('#add_lead_success').removeClass('d-none');
                        jQuery('#add_lead_err').html('');
                        jQuery('#add_lead_err').addClass('d-none');
                    }
                    else
                    {
                        jQuery('#add_lead_success').html('');
                        jQuery('#add_lead_success').addClass('d-none');
                        jQuery('#add_lead_err').html(response.msg);
                        jQuery('#add_lead_err').removeClass('d-none');
                    }
                },
                error: function(xhr) {
                    // let errors = xhr.responseJSON.errors;
                    // if (errors) {
                    //     alert(Object.values(errors).join('\n'));
                    // } else {
                        jQuery('#add_lead_err').html('Something went wrong!');
                        jQuery('#add_lead_err').removeClass('d-none');
                    //}
                }
            });
        }
    });
    $('#add_leads_modal').on('hidden.bs.modal', function () {
        var form = $('#add_lead_form');

        // Reset fields (optional)
        form[0].reset();

        // Reset jQuery validator
        form.validate().resetForm();
        jQuery('#lead_id').val('');
        jQuery('#add_lead_success').html('');
        jQuery('#add_lead_success').addClass('d-none');
        jQuery('#add_lead_err').html('');
        jQuery('#add_lead_err').addClass('d-none');
    });

    $(document).on('click','.edit_lead', function () {
        let id=jQuery(this).data('id');

        $.ajax({
            url: "{{ route('lead.edit') }}",
            method: "POST",
            data: { lead_id:id },
            dataType:'JSON',
            success: function(response) {
                if(response.success)
                {
                    jQuery('#lead_name').val(response.msg.name);
                    jQuery('#lead_email').val(response.msg.email);
                    jQuery('#lead_phone').val(response.msg.phone);
                    jQuery('#lead_company').val(response.msg.company);
                    if(response.msg.status == 1)
                    {
                        jQuery('#flexCheckDefault').prop('checked',true);
                    }
                    
                    jQuery('#assigned_to').val(response.msg.assigned_to);
                    jQuery('#lead_id').val(id);
                    $('#add_leads_modal').modal('show');
                }
                else
                {
                    alert(response.msg);
                }
            },
            error: function(xhr) {
                alert('Something went wrong!');
            }
        });
    });

    $(document).on('click','.delete_lead', function () {

        if (confirm('Are you sure?')) {
            let id=jQuery(this).data('id');

            $.ajax({
                url: "{{ route('lead.destroy') }}",
                method: "POST",
                data: { lead_id:id },
                dataType:'JSON',
                success: function(response) {
                    if(response.success)
                    {
                        $('#leads-table').DataTable().ajax.reload();
                    }
                    
                    alert(response.msg);
                },
                error: function(xhr) {
                    alert('Something went wrong!');
                }
            });
        } 
        
    });
    
    var drp =$('input[name="filter_by_date"]').daterangepicker({
        autoUpdateInput: false
    });
    $('#filter_by_date').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
        $('#leads-table').DataTable().ajax.reload();
    });

    $('#filter_by_date').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
        $('#leads-table').DataTable().ajax.reload();
    });
</script>
@endpush
</x-app-layout>


