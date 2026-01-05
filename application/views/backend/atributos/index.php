<div class="wraper container-fluid">
    <div class="page-title">
        <h3 class="title m-t-20">Atributos extra</h3>
    </div>

    <!-- Tabs-style-1 -->
    <div class="row">
        <div class="col-lg-12">
            <!-- grilla-datos -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Listado de atributos</h3>
                </div>
                <div class="panel-body">
                    <button class="btn btn-primary m-b-10" data-toggle="modal" data-target="#mdl-atributo">Crear nuevo atributo</button>
                    <table id="tbl-data" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                        <thead>
                        <tr>
                            <? foreach($cols as $col){ ?>
                                <th><?=ucfirst($col)?></th>
                            <? } ?>
                        </tr>
                        </thead>
                    </table>

                </div>
            </div>
            <!-- /grilla-datos -->
        </div>

    </div>

</div>

<!-- Page Content Ends -->
<!-- ================== -->
