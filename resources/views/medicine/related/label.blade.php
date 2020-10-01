       <!-- Attach Label -->
       <div class="card card-custom mb-10">
           <div class="card-header flex-wrap">
               <div class="card-title">
                   <h3 class="card-label">
                       Labels
                   </h3>
               </div>
               <div class="card-toolbar">
                   <!--begin::Button-->
                   <a href="{{ route('medicines.attachLabel') }}" class="btn btn-primary font-weight-bolder">
                       <i class="icon-xl la la-plus" text-success mr-5></i> Attach Label
                   </a>
                   <!--end::Button-->
               </div>
           </div>
           <div class="col-sm-12">
               <!--begin: Datatable-->
               <table
                   class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                   <tbody>
                       <tr>
                           <td style="width: 25%;">
                               <span class="text-muted"> Name</span>
                           </td>
                           <td>

                           </td>
                       </tr>
                   </tbody>

               </table>
               <!--end: Datatable-->
           </div>
       </div>
       <!--end: Attach Label-->
