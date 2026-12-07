<style>
  /*Slider Samping*/
  .leave-drawer {
    position: fixed;
    top: 0;
    right: 0;
    width: min(640px, 92vw);
    height: 100vh;
    background: #fff;
    box-shadow: -6px 0 24px rgba(0, 0, 0, 0.12);
    transform: translateX(100%);
    transition: transform 0.25s ease;
    z-index: 1050;
    display: flex;
    flex-direction: column;
  }

  .leave-drawer.is-open {
    transform: translateX(0);
  }

  .leave-drawer__body {
    padding: 16px;
    overflow-y: auto;
    flex: 1;
  }
</style>

<div class="content-wrapper">
    <!-- Main content -->
  <section class="content pt-3 px-1">
    <div class="container-fluid">
      <div class="flashmessage" style="display: none;"><?= $this->session->flashdata('message'); ?></div>
      <div class="card card-primary">
        <div class="card-header">
          <span>Leave arrangement</span>
          <div class="card-tools">
            <a href="#" class="text-light" id="btnOpenLeaveSummary">
              <i class="fas fa-calendar-alt"></i> Yearly Leave Summary
            </a>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-8" id="calendar" style=""></div>            
            <div class="col-4 p-3">
              <div class="card card-outline card-primary mt-2">
                <div class="card-header">
                  Description
                </div>
                <div class="card-body">
                  <table class="table table-sm table-borderless">
                    <tbody>
                      <tr>
                        <td><button class="btn btn-primary"></button></td>
                        <td>New</td>
                        <td><button class="btn btn-success"></button></td>
                        <td>Approved</td>
                        <td><button class="btn" style="background-color: #01ff70;"></button></td>
                        <td>SPI <i class="fas fa-check text-success"></i></td>
                      </tr>
                      <tr>
                        <td><button class="btn btn-danger"></button></td>
                        <td>Rejected</td>
                        <td><button class="btn btn-secondary"></button></td>
                        <td>Cancelled</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>              
              <div class="card card-outline card-primary mt-2" id="cardLeaveByDay">
                <div class="card-header">
                  Date : <span class="text-danger"><?= date("d F Y"); ?></span>
                </div>
                <div class="card-body">
                  <table class="table table-sm table-borderless" id="tableCardLeaveByDay">
                    <thead class="border-bottom">
                      <tr>
                        <th>No</th>
                        <th>Agent</th>
                        <th>Proposed at</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                      </tr>
                    </tbody>
                  </table>
                  <p class="mt-3">
                    <b class="text-danger"><i class="fas fa-info-circle"></i> CATATAN:</b>
                    <ul>
                      <li class="mb-3">Jika ada 2 orang atau lebih yang mengajukan cuti di hari yang sama, silakan rembukkan sendiri siapa yang mau cuti. Kalau tidak ada kata sepakat, yang di-approved yang lebih dulu mengajukan.</li>
                      <li class="mb-3">Kalau batal cuti, dihapus dari list ya. Supaya yang lain bisa isi slotnya.</li>
                      <li class="mb-3">Maksimal nge-plot/tag tanggal cuti <b class="text-danger">sesuai dengan jatah cuti tahunan/cuti kelipatan</b>.<br>Kalau melebihi jatah cuti, akan di-drop/dialokasikan ke agent yang antri berikutnya.</li>
                    </ul>
                </div>
              </div>
              <div class="card mt-2" id="">  
                <div class="card-body">
                    <?php
                      $year = date("Y");
                      $nextYear = date("Y", strtotime("+1 year"));
                      $lastYear = date("Y", strtotime("-1 year"));
                      $lastTwoYear = date("Y", strtotime("+2 year"));
                      $latestYear = '';
                      $nextCal = '';
                      $prevCal = '';
                      // cek file Working cal
                      $workingCalendarFile = FCPATH . 'assets/responsive_filemanager/source/' . $year .'/' . $nextYear . '_SEID_Working_Calendar.pdf';
                      if (is_file($workingCalendarFile)) {
                          $nextCal = base_url() . 'assets/responsive_filemanager/source/' . $year .'/' . $nextYear . '_SEID_Working_Calendar.pdf';
                          $prevCal = base_url() . 'assets/responsive_filemanager/source/' . $lastYear .'/' . $year . '_SEID_Working_Calendar.pdf';
                          $latestYear = $nextYear;
                      } else {
                          // File teu kapanggih
                          $nextCal = base_url() . 'assets/responsive_filemanager/source/' . $lastYear .'/' . $year . '_SEID_Working_Calendar.pdf';
                          $prevCal = base_url() . 'assets/responsive_filemanager/source/' . $lastTwoYear .'/' . $lastYear . '_SEID_Working_Calendar.pdf';
                          $latestYear = $year;
                      }
                    ?>
                  <div>
                    <a href="<?= $nextCal; ?>" target="_blank" class="h6 text-primary"><span class="fas fa-file-pdf"></span> Working calendar <?= $latestYear ?></a>
                  </div>
                  <div>
                    <a href="<?= $prevCal; ?>" target="_blank" class="h6 text-primary"><span class="fas fa-file-pdf"></span> Working calendar <?= $latestYear  - 1; ?></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Tambah Data Survey-->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addEventModalLabel">Add Leave Proposal</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form" method="POST" action="<?= base_url('leave/addNewLeave');?>" id="formAddLeave">
        <div class="modal-body">
          <div class="form-group row">
            <div class="col-sm-12">
              <input type="hidden" class="form-control" id="addLeaveId" name="addLeaveId" readonly>
            </div>
            <label for="addLeaveType" class="col-sm-4 col-form-label">Leave type</label>
            <div class="col-sm-8">
              <select type="" class="form-control custom-select" id="addLeaveType" name="addLeaveType">
                <option value="" selected>- pilih cuti / ijin -</option>
                <option value="Annual leave">Annual leave (cuti tahunan)</option>                 
                <option value="PKB leave">Special leave (cuti khusus PKB)</option>
                <option value="Unpaid leave">Unpaid leave (cuti potong gaji)</option>
                <option value="Others">Others (lainnya)</option>
              </select>
            </div>
          </div>              
          <div class="form-group row">
            <label for="addLeaveStartDate" class="col-sm-4 col-form-label">Start date</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" id="addLeaveStartDate" name="addLeaveStartDate" value="<?= date('Y-m-d');?>">
            </div>
          </div> 
          <div class="form-group row">
            <label for="addLeaveEndDate" class="col-sm-4 col-form-label">End date</label>
            <div class="col-sm-8">
              <input type="date" class="form-control" id="addLeaveEndDate" name="addLeaveEndDate" value="<?= date('Y-m-d');?>">
            </div>
          </div>
          <div class="form-group row">
            <label for="addLeaveReason" class="col-sm-4 col-form-label">Reason</label>
            <div class="col-sm-8">
              <input type="" class="form-control" id="addLeaveReason" name="addLeaveReason" placeholder="harus diisi alasan cuti">
            </div>
          </div>
          <div class="form-group row">
            <label for="addLeaveDescription" class="col-sm-4 col-form-label">Description</label>
            <div class="col-sm-8">
              <textarea class="form-control" id="addLeaveDescription" name="addLeaveDescription" placeholder="harus diisi, ketearangan tambahan"></textarea>
            </div>
          </div>
          <?php if($this->session->userdata('role_access') == 1 || $this->session->userdata('role_access') == 9 ): ?>
            <div class="form-group row formLeaveStatus">
              <label for="addLeaveStatus" class="col-sm-4 col-form-label">Status</label>
              <div class="col-sm-8">
                <select type="" class="form-control custom-select" id="addLeaveStatus" name="addLeaveStatus">
                  <option value="new">New</option>                 
                  <option value="approved">Approved</option>
                  <option value="rejected">Rejected</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </div>
            </div> 
            <div class="form-group row">
              <label for="addLeaveDatetime" class="col-sm-4 col-form-label">Proposed at</label>
              <div class="col-sm-8">
                <input type="" class="form-control" id="addLeaveDatetime" name="addLeaveDatetime">
              </div>
            </div>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <?php if($this->session->userdata('role_access') == 1 || $this->session->userdata('role_access') == 9 ): ?>
            <div class="" style="min-width: 168px; max-width: 170px;">
              <div class="pretty p-svg p-curve">
                <input type="checkbox" id="addLeaveSPI" name="addLeaveSPI" value="SPI">
                <div class="state p-success">
                  <!-- svg path -->
                  <svg class="svg svg-icon" viewBox="0 0 20 20">
                    <path d="M7.629,14.566c0.125,0.125,0.291,0.188,0.456,0.188c0.164,0,0.329-0.062,0.456-0.188l8.219-8.221c0.252-0.252,0.252-0.659,0-0.911c-0.252-0.252-0.659-0.252-0.911,0l-7.764,7.763L4.152,9.267c-0.252-0.251-0.66-0.251-0.911,0c-0.252,0.252-0.252,0.66,0,0.911L7.629,14.566z" style="stroke: white;fill:white;"></path>
                  </svg>
                  <label>SPI</label>
                </div>
              </div>
            </div>  
            <button type="button" class="btn btn-danger" id="buttonAddEventPurge" name="buttonAddEventPurge" style="display: none;"><i class="fas fa-trash"></i> Purge</button>
          <?php endif; ?>
          <button type="submit" class="btn btn-primary" id="buttonAddEventSubmit" name="buttonAddEventSubmit"><i class="fas fa-upload"></i> Propose</button>
          <button type="button" class="btn btn-warning" id="buttonAddEventDelete" name="buttonAddEventDelete" style="display: none;"><i class="fas fa-times"></i> Drop/delete</button>
          <button type="button" class="btn btn-primary" id="buttonAddEventUpdate" name="buttonAddEventUpdate" style="display: none;"><i class="fas fa-check"></i> Update</button>
        </div>
      </form> 
    </div>
  </div>
</div>

<!-- Sliding Panel Rangkuman Cuti Per Tahun -->
<div class="leave-drawer" id="leaveSummaryDrawer" aria-hidden="true">
  <div class="leave-drawer__header d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
    <div>
      <h6 class="mb-0 font-weight-bold">Yearly Leave Summary</h6>
      <small class="text-muted" id="summaryStatus">Pilih taun pikeun ningali data</small>
    </div>
    <div class="d-flex align-items-center" style="gap: 8px;">
      <select class="form-control form-control-sm custom-select" id="summaryYearSelect" style="width: 95px;">
        <?php
          $currentYear = (int) date('Y');
          for ($y = $currentYear + 1; $y >= $currentYear - 3; $y--):
        ?>
          <option value="<?= $y; ?>" <?= ($y === $currentYear) ? 'selected' : ''; ?>><?= $y; ?></option>
        <?php endfor; ?>
      </select>
      <button type="button" class="close" id="btnCloseLeaveSummary" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  </div>

  <div class="leave-drawer__body">
    <div class="mb-2 small text-muted d-flex flex-wrap" style="gap: 10px;">
      <span><i class="fas fa-square text-primary"></i> Proposed</span>
      <span><i class="fas fa-square text-success"></i> Approved</span>
      <span><i class="fas fa-square" style="color: #01ff70;"></i> SPI</span>
    </div>

    <div class="table-responsive">
      <table class="table table-sm table-bordered table-hover mb-0">
        <thead class="thead-light">
          <tr>
            <th>Agent</th>
            <th class="text-center" title="Total kuota cuti per tahun">Quota</th>
            <th class="text-center" title="Diajukeun (biru)">New</th>
            <th class="text-center" title="Approved (hejo kolot)">Appr</th>
            <th class="text-center" title="SPI (hejo ngora)">Total</th>
            <th>Approved Dates</th>
          </tr>
        </thead>
        <tbody id="summaryTableBody">
          <tr>
            <td colspan="6" class="text-center text-muted py-3">Belum dimuat</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>