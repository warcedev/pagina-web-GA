<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="<?= backend_assets() ?>img/favicon_1.ico">

    <title>Vista previa - Impresión</title>

    <!-- Bootstrap core CSS -->
    <link href="<?= backend_assets() ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= backend_assets() ?>css/bootstrap-reset.css" rel="stylesheet">
    <link href="<?= backend_assets() ?>css/print.css" rel="stylesheet">
</head>
</header>
<body class="big">
<div class="container">
    <div class="row">
        <?php foreach($pedidos as $p): ?>
            <!-- item -->
            <div class="col-md-6 col-sm-6 col-xs-6 address address-g">
                <div class="row">
                    <div class="col-md-5 col-sm-5 col-xs-5">
                        <img class="img-responsive" src="<?= assets() . 'cms/images/cms/logorotulo.png' ?>"/>
                    </div>
                    <div class="col-md-7 col-sm-7 col-sm-7">

                        <address class="text-right" style="
    font-size: 9px;">
                            <strong>Rca. Dominicana N° 133 c/ Mcal. Lopez</strong><br class="">
                            Tel/Fax: 223 103<br class="">
                            Email: nutrilab14@hotmail.com<br class="">
                            Asunción · Paraguay<br class="">
                        </address>

                    </div>
                </div> <!-- row -->
                <div class="row" style=" font-size: 9px;">
                    <div class="col-md-12">
                        <div class="panel-heading p-0">
                            <div class="rotulo-header">
                                <?php $pid = $p->cab->pid; ?>
                                <?php $iid = $p->cab->iid; ?>
                                <?php $attrEmbarazoMultiple = getAtributoUsuario($pacientes,$pid,'inf_embarazo_multiple'); ?>
                                <div class="titulo">NUTRICIÓN PARENTERAL</div>
                                <p><b>Paciente:</b><span><?=getNombreUsuario($pacientes,$pid)?></span> <?=$pid?></p>
                                <p><b>Institución:</b><span><?=getNombreUsuario($instituciones,$iid)?></span></p>
                                <p class="contenedor">
                                    <span class="left"><b>Sala:</b><span><?=$p->cab->sala?></span> </span>
                                    <span class="right">
                                    <?php if($attrEmbarazoMultiple): ?>
                                        <b>Embarazo múltiple:</b><span><?=$attrEmbarazoMultiple?></span>
                                    <?php endif; ?>
                                </span>
                                </p>
                                <p><b>Formulación indicada por:</b><span><?=$p->cab->indicado_por?></span></p>
                            </div>
                            <br/>
                        </div> <!-- panel heading -->

                        <table class="table table-bordered table-danger nutrilab-border">
                            <thead>
                            <tr>
                                <th scope="col">Composicion</th>
                                <th scope="col">%</th>
                                <th scope="col">Vol</th>
                                <th scope="col">Composicion</th>
                                <th scope="col">%</th>
                                <th scope="col">Vol.</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php
                                $col=0;
                                $rows = 0;
                                $row = '<tr>%s</tr>';
                                $items = [];
                                foreach($p->det as $item){
                                    $cm = ($item->cantidad_medida > 0)?formatoDecimal($item->cantidad_medida,2):'-.--';
                                    if($rows < 10):
                                        $items[$col][] = '<td colspan="2">'.$item->descripcion.'</td><td>'.$cm.'</td>';
                                    else:
                                        $col++;
                                        $rows=0;
                                        $items[$col][] = '<td colspan="2">'.$item->descripcion.'</td><td>'.$cm.'</td>';
                                    endif;
                                    $rows++;
                                }
                                $col=0;
                                $emptyTD = '<td colspan="2">&nbsp;</td><td>&nbsp;</td>';
                                for($i=0;$i<count($items[$col]);$i++):
                                    $col2 = (isset($items[$col+1][$i]))?$items[$col+1][$i]:$emptyTD;
                                    echo sprintf('<tr>%s%s</tr>',$items[$col][$i],$col2);
                                endfor;
                                ?>
                                <tr>
                                    <td scope="row" colspan="3">VCT: <?=$p->cab->vct?></td>
                                    <td colspan="3">Kcal NP: <?=$p->cab->kcal_np?></td>
                                </tr>
                                <tr>
                                    <td scope="row" colspan="3">N: <?=$p->cab->n?></td>
                                    <td colspan="3">Kcal NP/gr. N: <?=$p->cab->kcal_np_gr_n?></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-6 col-left">
                                <div class="rotulo-block"><p><b>Volumen Total:</b> <?=formatoDecimal($p->cab->volumen_total)?> ml</p></div>
                                <div class="rotulo-block">
                                    <? $fecha_elaboracion = $p->cab->fecha_hora_elaboracion; ?>
                                    <? $fecha_vencimiento = $p->cab->fecha_vencimiento; ?>
                                    <p><b>Elaboración:</b> <?=(!empty($fecha_elaboracion))?formatoFecha($fecha_elaboracion):''; ?></p>
                                    <p><b>Vencimiento:</b> <?=(!empty($fecha_vencimiento))?formatoFecha($fecha_vencimiento):''; ?></p>
                                    <p><b>Lote:</b> <?=$p->cab->lote?></p>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6 col-right">
                                <div class="rotulo-block"><p><b>Goteo:</b> <?=formatoDecimal($p->cab->goteo)?>  mL/h</p></div>
                                <div class="rotulo-block grande"><img class="img-responsive center-block" src="<?=assets() . 'cms/images/cms/logorotulo.png'?>" /></div>
                            </div>
                        </div>
                    </div> <!-- col -->
                </div> <!-- row -->
                <div class="row text-center rotulo-condicion grande">
                    <p>Conservar entre 2° - 8° C°</p>
                </div>
                <div class="row text-center nutrilab-color rotulo-footer">
                    <p class="nutrilab-color" >PARA USO E. V. EXCLUSIVAMENTE</p>
                </div>
            </div>
            <!-- /item -->
        <?php endforeach; ?>
    </div>
</div>    <!-- container -->
</body>
<footer>
</footer>
<!-- Page Content Ends -->
<!-- ================== -->
</html>
