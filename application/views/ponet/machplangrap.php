<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="page-header d-print-none m-2">
    <div class="container-xl d-flex justify-content-between">
        <h2 class="page-title p-2">
            NET MACH PLANNING
        </h2>
        <div class="col-md-6 d-flex pr-0">
            <a href="<?= base_url().'ponet' ?>" class="btn btn-primary btn-sm ms-auto"><i class="fa fa-arrow-left"></i><span class="ml-1">Kembali</span></a>
        </div>
    </div>
</div>
<div class="page-body mt-0">
    <div class="container-xl">
        <div class="card">
            <div class="card-body p-2">
                <div class="row">
                    <div class="col-12 mb-1">
                        <div class="row mb-1">
                            <div class="col-4 mb-1 font-kecil line-11">
                                Legend:<br>
                                <span class="badge mr-1" style="background-color: #FF0000;"></span> Japan PO, 
                                <span class="badge mr-1" style="background-color: #008080;"></span> Japan Hikiai<br>
                                <span class="badge mr-1" style="background-color: #0000FF;"></span> Export PO, 
                                <span class="badge mr-1" style="background-color: #ef00eb;"></span> Export Hikiai<br>
                                <span class="badge mr-1" style="background-color: #00FF00;"></span> Domestic PO, 
                                <span class="badge mr-1" style="background-color: #555555;"></span> Domestic Hikiai<br>
                            </div>
                            <div class="col-6 mb-1">
                                <div class="row mb-1">
                                    <div class="col-5"></div>
                                    <div class="col-3">
                                        <select name="machpitch" id="machpitch" class="form-select font-kecil my-1">
                                        <option value="">All Pitch</option>
                                        <option value="2.0" <?php if($this->session->userdata('pitchmachplan')=='2.0'){ echo "selected"; } ?> >Pitch 2.0</option>
                                        <option value="2.5" <?php if($this->session->userdata('pitchmachplan')=='2.5'){ echo "selected"; } ?> >Pitch 2.5</option>
                                        <option value="3.0" <?php if($this->session->userdata('pitchmachplan')=='3.0'){ echo "selected"; } ?> >Pitch 3.0</option>
                                        <option value="3.5" <?php if($this->session->userdata('pitchmachplan')=='3.5'){ echo "selected"; } ?> >Pitch 3.5</option>
                                        <option value="4.0" <?php if($this->session->userdata('pitchmachplan')=='4.0'){ echo "selected"; } ?> >Pitch 4.0</option>
                                        <option value="4.5" <?php if($this->session->userdata('pitchmachplan')=='4.5'){ echo "selected"; } ?> >Pitch 4.5</option>
                                        <option value="5.0" <?php if($this->session->userdata('pitchmachplan')=='5.0'){ echo "selected"; } ?> >Pitch 5.0</option>
                                        <option value="5.5" <?php if($this->session->userdata('pitchmachplan')=='5.5'){ echo "selected"; } ?> >Pitch 5.5</option>
                                        <option value="6.0" <?php if($this->session->userdata('pitchmachplan')=='6.0'){ echo "selected"; } ?> >Pitch 6.0</option>
                                        <option value="6.5" <?php if($this->session->userdata('pitchmachplan')=='6.5'){ echo "selected"; } ?> >Pitch 6.5</option>
                                        <option value="7.0" <?php if($this->session->userdata('pitchmachplan')=='7.0'){ echo "selected"; } ?> >Pitch 7.0</option>
                                        <option value="12.0" <?php if($this->session->userdata('pitchmachplan')=='12.0'){ echo "selected"; } ?> >Pitch 12.0</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <select name="machnumber" id="machnumber" class="form-select font-kecil my-1">
                                        <option value="">All Machine</option>
                                        <?php foreach($mesinnetting->result_array() as $mesin): ?>
                                            <option value="<?= $mesin['mach_no'] ?>" <?php if($this->session->userdata('nomormachplan')==$mesin['mach_no']){ echo "selected"; } ?> ><?= $mesin['mach_no'] ?></option>
                                        <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 font-kecil mb-1">
                                <div class="ms-auto">
                                    <div class="mb-1 font-kecil">
                                        <!-- <label class="form-label">Input group</label> -->
                                        <div class="input-group my-1 font-kecil">
                                            <select name="texttahungrapmach" id="texttahungrapmach" class="form-select form-control font-kecil font-bold">
                                                <option value="">--Pilih Tahun--</option>
                                                <?php $awtahun = date('Y'); ?>
                                                <?php for($ixt=-10;$ixt<=3;$ixt++){ $thune = $awtahun+$ixt; ?>
                                                    <option class="text-green" value="<?= $thune ?>" <?php if($thune==$this->session->userdata('thmachplan')){ echo "selected"; } ?>><?= $thune ?></option>
                                                <?php } ?>
                                            </select>
                                            <button class="btn btn-success font-kecil" id="btnapplygrapmach" type="button">Apply !</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="m-0">
                    </div>
                    <div class="col-12 mt-2 oveflow-auto">
                        <!-- <h3 class="mb-1">List Instruksi</h3>
                        <hr class="m-0"> -->
                        <div class="overflow-auto" style="min-height: 250px;">
                            <div class="loader-div-data hilang" id="load-div">
                                <!-- <div class="loader"></div> -->
                                <div class="container container-slim py-4 mt-5">
                                    <div class="text-center">
                                        <div class="mb-1">
                                            <a href="." class="navbar-brand navbar-brand-autodark"><img src="<?= base_url() . 'assets/image/logosystem3.png'; ?>" height="45" alt=""></a>
                                        </div>
                                        <div class="text-black mb-2">Preparing data, Please wait..</div>
                                        <div class="progress progress-sm">
                                        <div class="progress-bar progress-bar-indeterminate"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <table id="tabelnya" class="table order-column table-hover table-bordered mt-2">
                                <thead class="sticky-top">
                                    <tr class="sticky-top text-left">
                                        <th class="text-center text-nowrap">#</th>
                                        <th class="text-center text-nowrap line-11">Mach<br>No</th>
                                        <th class="text-center text-nowrap">Spek</th>
                                        <!-- <th class="text-center text-nowrap">Stat PP</th>
                                        <th class="text-center text-nowrap">Stat NT</th> -->
                                        <th class="text-center" colspan="3" id="tbheadjan"><?= $this->session->userdata('thmachplan') ?>-01</th>
                                        <th class="text-center" colspan="3" id="tbheadfeb"><?= $this->session->userdata('thmachplan') ?>-02</th>
                                        <th class="text-center" colspan="3" id="tbheadmar"><?= $this->session->userdata('thmachplan') ?>-03</th>
                                        <th class="text-center" colspan="3" id="tbheadjapr"><?= $this->session->userdata('thmachplan') ?>-04</th>
                                        <th class="text-center" colspan="3" id="tbheadmei"><?= $this->session->userdata('thmachplan') ?>-05</th>
                                        <th class="text-center" colspan="3" id="tbheadjun"><?= $this->session->userdata('thmachplan') ?>-06</th>
                                        <th class="text-center" colspan="3" id="tbheadjul"><?= $this->session->userdata('thmachplan') ?>-07</th>
                                        <th class="text-center" colspan="3" id="tbheadagt"><?= $this->session->userdata('thmachplan') ?>-08</th>
                                        <th class="text-center" colspan="3" id="tbheadsep"><?= $this->session->userdata('thmachplan') ?>-09</th>
                                        <th class="text-center" colspan="3" id="tbheadokt"><?= $this->session->userdata('thmachplan') ?>-10</th>
                                        <th class="text-center" colspan="3" id="tbheadnop"><?= $this->session->userdata('thmachplan') ?>-11</th>
                                        <th class="text-center" colspan="3" id="tbheaddes"><?= $this->session->userdata('thmachplan') ?>-12</th>
                                        <!-- <th class="text-center text-nowrap">#</th> -->
                                    </tr>
                                </thead>
                                <tbody class="table-tbody" id="body-table" style="font-size: 13px !important;">
                                    <?php if($datamesin->num_rows() > 0): ?>
                                        <?php $no=1; foreach($datamesin->result_array() as $mesin): ?>
                                            <?php $wrngrap = 'background-color: #2bb43f;'; ?>
                                            <?php $wrnfont = 'color: #2bb43f !important;'; ?>
                                            <tr class="font-kecil">
                                                <td class="text-center text-secondary"><?= $no++; ?></td>
                                                <td class="text-center font-bold"><?= $mesin['mach_no'] ?></td>
                                                <td class="text-nowrap"><?= str_replace('(ARROZA)','',$mesin['mach_name']) ?></td>
                                                <?php $getinstr = getdatainstnet($mesin['mach_no']); ?>
                                                <?php $arrkondisi= []; $skiptgl=[];  $dattgl = getdatatgldalamtahun($this->session->userdata('thmachplan')); ?>
                                                <?php foreach($getinstr->result_array() as $instr){
                                                    $isi = [];
                                                    foreach($dattgl as $tgl){
                                                        if($tgl==$instr['dateplan']){
                                                            $tglawal = new DateTimeImmutable($instr['dateplan']);
                                                            $lama = ($instr['day']+$instr['dayoff'])-1;
                                                            $tglakhir = $tglawal->modify('+'.$lama.' day')->format('Y-m-d');
                                                            for($ke=0; $ke<=$lama; $ke++){
                                                                $tglu = $tglawal->modify('+'.$ke.' day')->format('Y-m-d');
                                                                if(in_array($tglu,$skiptgl)){ continue; }
                                                                $date = new DateTimeImmutable($tglu);
                                                                if($date->format('Y')!=$this->session->userdata('thmachplan')) { continue; }
                                                                $dayNumber = (int) $date->format('d');
                                                                $monthNumber = (int) $date->format('m');
                                                                $ln = $dayNumber < 11 ? 1 : ($dayNumber < 21 ? 2 : 3);
                                                                $dari = ($monthNumber*3)-2;
                                                                $jadi = $dari+($ln-1);
                                                                
                                                                array_push($skiptgl,$tglu);
                                                                if(array_key_exists($jadi-1,$arrkondisi)){
                                                                    $arrkondisi[$jadi-1] = array_merge($arrkondisi[$jadi-1],array(array('tgl'=>$tglu,'mode'=>1,'stat'=>$instr['statpo'],'negara'=>$instr['negara'])));
                                                                }else{
                                                                    $arrkondisi[$jadi-1] = array(array('tgl'=>$tglu,'mode'=>1,'stat'=>$instr['statpo'],'negara'=>$instr['negara']));
                                                                }
                                                            }
                                                            break;
                                                        }else{
                                                            if(!in_array($tgl,$skiptgl)){
                                                                if($tgl!=$instr['dateplan']){
                                                                    $date = new DateTimeImmutable($tgl);
                                                                    if($date->format('Y')!=$this->session->userdata('thmachplan')) { continue; }
                                                                    $dayNumber = (int) $date->format('d');
                                                                    $monthNumber = (int) $date->format('m');
                                                                    $ln = $dayNumber < 11 ? 1 : ($dayNumber < 21 ? 2 : 3);
                                                                    $dari = ($monthNumber*3)-2;
                                                                    $jadi = $dari+($ln-1);
                                                                    
                                                                    array_push($skiptgl,$tgl);
                                                                    if(array_key_exists($jadi-1,$arrkondisi)){
                                                                        $arrkondisi[$jadi-1] = array_merge($arrkondisi[$jadi-1],array(array('tgl'=>$tgl,'mode'=>0,'stat'=>'','negara'=>'')));
                                                                    }else{
                                                                        $arrkondisi[$jadi-1] = array(array('tgl'=>$tgl,'mode'=>0,'stat'=>'','negara'=>''));
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        array_push($skiptgl,$tgl);
                                                    }
                                                } ?>
                                                <?php 
                                                    foreach($dattgl as $tgl){
                                                        if(in_array($tgl,$skiptgl)){ continue; }
                                                        $date = new DateTimeImmutable($tgl);
                                                        if($date->format('Y')!=$this->session->userdata('thmachplan')) { continue; }
                                                        $dayNumber = (int) $date->format('d');
                                                        $monthNumber = (int) $date->format('m');
                                                        $ln = $dayNumber < 11 ? 1 : ($dayNumber < 21 ? 2 : 3);
                                                        $dari = ($monthNumber*3)-2;
                                                        $jadi = $dari+($ln-1);
                                                        
                                                        array_push($skiptgl,$tgl);
                                                        if(array_key_exists($jadi-1,$arrkondisi)){
                                                            $arrkondisi[$jadi-1] = array_merge($arrkondisi[$jadi-1],array(array('tgl'=>$tgl,'mode'=>0,'stat'=>'','negara'=>'')));
                                                        }else{
                                                            $arrkondisi[$jadi-1] = array(array('tgl'=>$tgl,'mode'=>0,'stat'=>'','negara'=>''));
                                                        }
                                                    }
                                                 ?>
                                                <?php for($k=1; $k<=36; $k++){ ?>
                                                    <?php $borderl = $k%3!=0 ? "border: none;" : "border-left: none;border-right-color: black;";  ?>
                                                    <?php if($getinstr->num_rows() > 0){ $adareq=0; $arrisi = []; ?>
                                                        <td style="<?= $borderl ?> padding:0 !important;width: 100px;" class="text-secondary text-red text-nowrap">
                                                            <div class="font-kecil" style="height: 17px !important; margin-top: 5px; display: flex;">
                                                                <?php foreach($arrkondisi[$k-1] as $celi): ?>
                                                                <?php 
                                                                    $country = trim($celi['negara'])=='JAPAN' ? 1 : (trim($celi['negara'])=='INDONESIA' ? 2 : 3);
                                                                    $warna = '';
                                                                    switch ($country) {
                                                                        case 1:
                                                                            if($celi['stat']==1){
                                                                                $warna = 'background-color: #FF0000; color: #FF0000;';
                                                                            }else{
                                                                                $warna = 'background-color: #008080; color: #008080;';
                                                                            }
                                                                            break;
                                                                        case 2:
                                                                            if($celi['stat']==1){
                                                                                $warna = 'background-color: #00FF00; color: #00FF00;';
                                                                            }else{
                                                                                $warna = 'background-color: #555555; color: #555555;';
                                                                            }
                                                                            break;
                                                                        case 3:
                                                                            if($celi['stat']==1){
                                                                                $warna = 'background-color: #0000FF; color: #0000FF;';
                                                                            }else{
                                                                                $warna = 'background-color: #ef00eb; color: #ef00eb;';
                                                                            }
                                                                            break;
                                                                        
                                                                        default:
                                                                            # code...
                                                                            break;
                                                                    }
                                                                    
                                                                ?>
                                                                    <?php if($celi['mode']==1){ ?>
                                                                        <div class="text-center" style="width:14.4% !important;<?= $warna ?>">.</div>
                                                                    <?php }else{ ?>
                                                                        <div class="bg-gray text-center" style="width:14.4% !important; color: #828282" >.</div>
                                                                    <?php } ?>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        </td>
                                                    <?php }else{ ?>
                                                        <td style="<?= $borderl ?> padding:0 !important;width: 100px;" class="text-secondary text-red text-nowrap">
                                                            <div class="font-kecil" style="background-color: black; height: 17px !important; margin-top: 5px; display: flex;"></div>
                                                        </td>
                                                    <?php } ?>
                                                <?php } ?>
                                                <!-- <td class="text-center font-bold" style="font-size: 12px; padding: 0;"> > </td> -->
                                            </tr>
                                       <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="54" class="text-center">Data tidak ada, Klik <span class="text-green">Apply !</span></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>