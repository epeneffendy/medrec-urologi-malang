<?php
    $a_ya = array("y"=>"Ya", "t"=>"Tidak");
?>
<table width="100%" class="form-table" border=0>
                      <tr>
                        <td><strong>U.S.G</strong></td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Abdomen</td>
                        <td width="30%">
                             <?php echo ctrlUi::createDatePicker('tgl_fileabdomen',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file" name="fileabdomen" id="fileabdomen"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          
                          <button class="btn btn-danger" type="button">Add</button>
                       
                        </td>
                        <td>

                        </td>
                      </tr> 

                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Urologi</td>
                        <td width="30%">
                             <?php echo ctrlUi::createDatePicker('tgl_fileurologi',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                              <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 
                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Testis</td>
                        <td width="30%">
                             <?php echo ctrlUi::createDatePicker('tgl_filetestis',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file" name="file_testis"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 
                       <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Transrektral</td>
                        <td width="30%">
                             <?php echo ctrlUi::createDatePicker('tgl_filetransektral',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;" >Volume</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createTextBox('volume',$row_terapi['volume'],'span6',10,20,true,''); ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;">PSAD</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createTextBox('psad',$row_terapi['psad'],'span6',10,20,true,''); ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;" >Area Hipoekoik</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createSelect('area_hipoekoik',$a_ya,$row['keadaan_plg'],'form-input',true,'',true,'none'); ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;" >Kalsifikasi</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createSelect('kalsifikasi',$a_ya,$row['keadaan_plg'],'form-input',true,'',true,'none'); ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;" >Biopsi</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                           <?php echo ctrlUi::createSelect('biopsi',$a_ya,$row['keadaan_plg'],'form-input',true,'',true,'none'); ?>
                        </td>
                      </tr>



                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Retrograde Uretrografi</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_fileRetrogradeUretrografi',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                            <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 


                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >CT-Scan</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr>


                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >MRI</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 


                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >IVU</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 


                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Bipolar Voiding Uretrosistografi</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 

                    <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Sistografi </td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr>                       

                    <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Voiding SIstouretrografi </td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 

                    <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Antegrade Pyelografi</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr> 
                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Uroflometri</td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr>

                       <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;" >QMAX</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createTextBox('volume',$row_terapi['volume'],'span6',10,20,true,''); ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;">Voiding</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createTextBox('psad',$row_terapi['psad'],'span6',10,20,true,''); ?>
                        </td>
                      </tr>
                      <tr>
                        <td width="20%" style="padding-left:40px;vertical-align:top;">Post Void Residual</td>
                        <td width="30%" style="padding-left:40px;vertical-align:top;">
                            <?php echo ctrlUi::createTextBox('psad',$row_terapi['psad'],'span6',10,20,true,''); ?>
                        </td>
                      </tr>

                      <tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Urodinamik </td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                          <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr>
<tr>
                        <td width="20%" style="padding-left:20px;vertical-align:top;" >Lain-Lain </td>
                        <td width="30%" >
                             <?php echo ctrlUi::createDatePicker('tgl_file',formatDate($row['tgl_file']),'form-input',15,20,true,''); ?>
                             <div class="fileupload fileupload-new" data-provides="fileupload">
                                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"></div>
                                <div>
                                    <span class="btn btn-file">
                                        <span class="fileupload-new">Select image</span>
                                        <span class="fileupload-exists">Change</span>
                                        <input type="file"/>
                                    </span>
                                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                                </div>
                            </div>
                        </td>
                        <td>
                        <button class="btn btn-danger" type="button">Add</button>
                        </td>
                        <td>

                        </td>
                      </tr>

                      <tr>
                        <td style="padding-left:20px;">
                          
                        </td>
                      </tr>

                    </table>  