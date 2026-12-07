<div class="content-wrapper">
  <section class="content pt-3 px-1">
    <div class="container-fluid">
      <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>
      <!-- PHP Function -->
      <?php require 'elearning-functions.php'; ?>
      <style>
          /* Teks label jadi biru jeung tebel nalika radio checked */
        .pretty input[type="radio"]:checked ~ .state label {
          color: #007bff; /* atawa ganti jadi #007bff mun maké Bootstrap 4 */
          font-weight: 700;
        }

        /* Opsional: transisi halus sangkan teu ngajleng teuing */
        .pretty .state label {
          transition: color 0.10s ease-in-out;
        }

        .pretty-vertical-list {
            display: flex;
            flex-direction: column;
            align-items: flex-start; /* sangkan lebar item pas jeung eusina, teu manjang ka gigir */
            gap: 8px; /* jarak antar-baris ka handap */
        }

            /* Reset margin-right bawaan pretty-checkbox sangkan jarakna konsisten */
        .pretty-vertical-list .pretty {
            margin-right: 0;
        }
      </style>

      <div class="row">
        <div class="col-sm" id="elearningAssignmentList">
          <div class="card card-primary">
            <div class="card-header">
                Verbal test
                <div class="card-tools">
                    <a href="#" class="text-white mr-3" data-toggle="modal" data-target="#elearningVerbalTestAdd"><i class="fas fa-plus-circle"></i> New Entry</a>
                </div>
            </div>
            <div class="card-body">
                <form class="mb-3" action="" method="post" style="width: 680px;">
                    <label for="verbalTestStartPeriod">Period</label>
                    <input type="date" class="custom-select" name="verbalTestStartPeriod" id="verbalTestStartPeriod" style="width: 160px;" value="<?= $startPeriod; ?>">
                    <label for="verbalTestEndPeriod">to</label>
                    <input type="date" class="custom-select" name="verbalTestEndPeriod" id="verbalTestEndPeriod" style="width: 160px;" value="<?= $endPeriod; ?>">
                    <label for="verbalTestAgent" class="ml-5">Agent</label>                
                    <select class="col-2 custom-select" name="verbalTestAgent" id="verbalTestAgent">
                        <option value="<?= $agent ?>" selected><?= $agent ?></option>
                        <option value="">- all agents -</option>
                        <?php if ($this->session->userdata('role_access') == 1 || $this->session->userdata('role_access') == 5 || $this->session->userdata('role_access') == 9 ) : ?>
                            <?php foreach ($allagents as $row) : ?>
                                <option value="<?= $row['user_id']; ?>"><?= $row['user_id']; ?></option>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <option value="<?= $this->session->userdata('user_id'); ?>" selected><?= $this->session->userdata('user_id'); ?></option>
                        <?php endif; ?>
                    </select>
                    <button type="submit" class="btn btn-outline-primary" id="verbalTestButtonSubmit" name="verbalTestButtonSubmit">Go</button>
                </form>
                        
                <p class="h5 text-indigo mt-5"><i class="fas fa-info-circle text-primary"></i> Verbal Test</p>
                <blockquote class="blockquote text-muted mb-5 rounded">Elearning Verbal Test atau lebih singkatnya Verbal Test, adalah tes pengetahuan/keterampilan mengenai produk ataupun hal lainnya yang berkaitan dengan pelayananan konsumen atau workflow di CCC.</blockquote>
                        
                
                <p class="h5 text-indigo"><i class="fas fa-book text-primary"></i> Detail Verbal Test</p>
                <table class="table table-bordered table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Month</th>
                            <th>Agent</th>
                            <th>Category</th>
                            <th>Question</th>
                            <th>Understanding</th>
                            <th>Remark</th>
                            <th>Test by</th>
                            <th>...</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach($verbalTestResultByPeriod as $row) : ?>
                            <tr>
                                <td class="text-center align-middle"><?= $i++; ?></td>
                                <td class="text-center align-middle"><?= date("M Y", strtotime($row['date'])); ?></td>
                                <td class="align-middle"><?= $row['agent']; ?></td>
                                <td class="align-middle"><?= $row['question_category']; ?></td>
                                <td class="align-middle"><?= $row['question_detail']; ?></td>
                                <td class="align-middle"><?= scoreToLevel($row['answer1_score']); ?></td>
                                <td class="align-middle"><?= $row['remark']; ?></td>
                                <td class="align-middle">
                                    <?= $row['saved_by']; ?>
                                    <br>
                                    <small class="text-muted"><?= date("d M Y H:i", strtotime($row['saved_at'])); ?></small>
                                </td>
                                <td class="align-middle">
                                    <i class="fas fa-edit"></i>
                                    &nbsp;
                                    <i class="fas fa-times"></i>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="row">
                    <div class="col-sm">
                        
                    </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="elearningVerbalTestAdd" tabindex="-1" role="dialog" aria-labelledby="elearningVerbalTestAddLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="elearningVerbalTestAddLabel">Entry New Verbal Test</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <!-- date (date - NOT NULL) -->
                        <div class="col-md-3">
                            <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="elearningVerbalTestAddDate" name="elearningVerbalTestAddDate" value="<?= date("Y-m-d") ?>" required>
                        </div>

                    <!-- agent (varchar(32) - NOT NULL) -->
                        <div class="col-md-6">
                            <label for="elearningVerbalTestAddAgent" class="form-label">Agent <span class="text-danger">*</span></label>
                            <select class="custom-select js-example-basic-single" id="elearningVerbalTestAddAgent" name="elearningVerbalTestAddAgent" maxlength="32"required>
                                <option value="">- select agent -</option>
                                <?php foreach ($allagents as $row) : ?>
                                    <option value="<?= $row['user_id']; ?>"><?= $row['user_id']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- question_category (varchar(128) - NULL) -->
                    <div class="mb-3">
                        <label for="question_category" class="form-label">Question Category</label>
                        <div class="mb-4 mt-2">
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryGeneralCS" name="elearningVerbalTestAddCategory" value="General CS" />
                                <div class="state p-primary-o">
                                    <label>General & CS</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryAirConditioner" name="elearningVerbalTestAddCategory" value="Air Conditioner" />
                                <div class="state p-primary-o">
                                    <label>AC</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryPci" name="elearningVerbalTestAddCategory" value="PCI" />
                                <div class="state p-primary-o">
                                    <label>AP & PCI</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryAudio" name="elearningVerbalTestAddCategory" value="Audio" />
                                <div class="state p-primary-o">
                                    <label>Audio</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryRefrigerator" name="elearningVerbalTestAddCategory" value="Refrigerator" />
                                <div class="state p-primary-o">
                                    <label>Refrigerator</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategorySha" name="elearningVerbalTestAddCategory" value="SHA" />
                                <div class="state p-primary-o">
                                    <label>SHA</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryTelevision" name="elearningVerbalTestAddCategory" value="Television" />
                                <div class="state p-primary-o">
                                    <label>TV</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryWashingMachine" name="elearningVerbalTestAddCategory" value="Washing Machine" />
                                <div class="state p-primary-o">
                                    <label>WM</label>
                                </div>
                            </div>
                            <div class="pretty p-default p-curve">
                                <input type="radio" id="elearningVerbalTestAddCategoryOthers" name="elearningVerbalTestAddCategory" value="Others" />
                                <div class="state p-primary-o">
                                    <label>Others</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- question_detail (varchar(4096) - NOT NULL) -->
                    <div class="mb-3">
                        <label for="elearningVerbalTestAddQuestion" class="form-label">Question Detail <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="elearningVerbalTestAddQuestion" name="elearningVerbalTestAddQuestion" rows="3" maxlength="4096" placeholder="Detail patarosan..." required></textarea>
                    </div>
                    
                    <!-- Answer 1 (NOT NULL) -->
                    <div class="row mb-3">
                        <div class="col-md">
                            <label for="answer1_weight" class="form-label">Answer/Understanding Level <span class="text-danger">*</span></label>
                            <div class="pretty-vertical-list pl-3">
                                <div class="pretty p-default p-curve my-1">
                                    <input type="radio" id="elearningVerbalTestAddAnswer5" name="elearningVerbalTestAddAnswer" value="5" />
                                    <div class="state p-primary-o">
                                        <label>Correct, Complete, and Clear Answer <em class="text-muted">(Jawaban tepat, lengkap, dan jelas)</em></label>
                                    </div>
                                </div>
                                <div class="pretty p-default p-curve my-1">
                                    <input type="radio" id="elearningVerbalTestAddAnswer4" name="elearningVerbalTestAddAnswer" value="4" />
                                    <div class="state p-primary-o">
                                        <label>Correct Answer but Ambigous <em class="text-muted">(Jawaban tepat tapi kurang lengkap/ambigu)</em></label>
                                    </div>
                                </div>
                                <div class="pretty p-default p-curve my-1">
                                    <input type="radio" id="elearningVerbalTestAddAnswer3" name="elearningVerbalTestAddAnswer" value="3" />
                                    <div class="state p-primary-o">
                                        <label>Correct but Incomplete <em class="text-muted">(Jawaban sesuai tapi kurang lengkap)</em></label>
                                    </div>
                                </div>
                                <div class="pretty p-default p-curve my-1">
                                    <input type="radio" id="elearningVerbalTestAddAnswer2" name="elearningVerbalTestAddAnswer" value="2" />
                                    <div class="state p-primary-o">
                                        <label>Partially Correct Answer <em class="text-muted">(Jawaban kurang sesuai/tepat)</em></label>
                                    </div>
                                </div>
                                <div class="pretty p-default p-curve my-1">
                                    <input type="radio" id="elearningVerbalTestAddAnswer1" name="elearningVerbalTestAddAnswer" value="1" />
                                    <div class="state p-primary-o">
                                        <label>Wrong Answer <em class="text-muted">(Jawaban salah)</em></label>
                                    </div>
                                </div>
                                <div class="pretty p-default p-curve my-1">
                                    <input type="radio" id="elearningVerbalTestAddAnswer1" name="elearningVerbalTestAddAnswer" value="0" />
                                    <div class="state p-primary-o">
                                        <label>Did Not Answered <em class="text-muted">(Tidak menjawab)</em></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- remark (varchar(1024) - NULL) -->
                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark</label>
                        <textarea class="form-control" id="elearningVerbalTestAddRemark" name="elearningVerbalTestAddRemark"  rows="1" maxlength="1024" placeholder="Catetan tambahan (opsional)"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary"><i class="fas fa-save"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>