<?php
$appointments = AppointmentData::getAll();
$persons = PersonData::getAll();
$professionals = ProfessionalData::getAll();
?>
<div class="row mb-4">
  <div class="col-md-12">
    <div class="card border-0 shadow-sm bg-indigo-900 text-white p-4" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
      <div class="d-flex align-items-center">
        <div class="avatar avatar-xl bg-white bg-opacity-10 text-white me-4 rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 80px; height: 80px; backdrop-filter: blur(10px);">
          <i class="bi bi-rocket-takeoff fs-1"></i>
        </div>
        <div>
          <h1 class="h3 fw-bold mb-1">Panel de Control <span class="text-indigo-400">BookStyle</span></h1>
          <p class="mb-0 opacity-75">Bienvenido al sistema de gestión profesional</p>
        </div>
        <div class="ms-auto d-none d-lg-block">
            <div class="bg-white bg-opacity-10 p-3 rounded-pill backdrop-blur">
                <span class="fw-bold"><i class="bi bi-clock me-2"></i> <?php echo date("d M, Y"); ?></span>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Citas Totales -->
  <div class="col-6 col-lg-4">
    <div class="card border-0 shadow-sm h-100 overflow-hidden">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="p-3 bg-indigo-100 text-indigo-600 rounded-3">
                <i class="bi bi-calendar2-check fs-4"></i>
            </div>
        </div>
        <div class="h2 fw-bold mb-1"><?php echo count($appointments); ?></div>
        <div class="text-muted small fw-bold text-uppercase tracking-wider">Citas Totales</div>
      </div>
      <div class="progress rounded-0" style="height: 4px;">
        <div class="progress-bar bg-indigo-500" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
      </div>
    </div>
  </div>

  <!-- Clientes -->
  <div class="col-6 col-lg-4">
    <div class="card border-0 shadow-sm h-100 overflow-hidden">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="p-3 bg-emerald-100 text-emerald-600 rounded-3" style="background:#d1fae5; color:#059669">
                <i class="bi bi-people fs-4"></i>
            </div>
        </div>
        <div class="h2 fw-bold mb-1"><?php echo count(PersonData::getClients()); ?></div>
        <div class="text-muted small fw-bold text-uppercase tracking-wider">Clientes</div>
      </div>
    </div>
  </div>



  <!-- Profesionales -->
  <div class="col-6 col-lg-4">
    <div class="card border-0 shadow-sm h-100 overflow-hidden">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="p-3 bg-amber-100 text-amber-600 rounded-3" style="background:#fef3c7; color:#d97706">
                <i class="bi bi-person-badge fs-4"></i>
            </div>
        </div>
        <div class="h2 fw-bold mb-1"><?php echo count($professionals); ?></div>
        <div class="text-muted small fw-bold text-uppercase tracking-wider">Staff Activo</div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4 g-4">
  <div class="col-md-8">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-white border-bottom-0 p-4 d-flex align-items-center">
        <h5 class="fw-bold mb-0">Próximas Reservas</h5>
        <a href="./?view=appointments&opt=all" class="ms-auto btn btn-light btn-sm fw-bold">Ver Calendario</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-muted small">
              <tr>
                <th class="ps-4">Cliente</th>
                <th>Servicio</th>
                <th>Profesional</th>
                <th>Fecha/Hora</th>
                <th class="pe-4">Estado</th>
              </tr>
            </thead>
            <tbody>
              <?php if(count($appointments)>0): ?>
                  <?php foreach(array_slice($appointments, 0, 5) as $app): 
                      $per = PersonData::getById($app->person_id);
                      $pro = ProfessionalData::getById($app->professional_id);
                      $u_pro = UserData::getById($pro->user_id);
                      $svc = ProductData::getById($app->product_id);
                  ?>
                  <tr>
                    <td class="ps-4 fw-bold"><?php echo $per->name." ".$per->lastname; ?></td>
                    <td class="small text-indigo-600 fw-bold"><?php echo $svc ? $svc->name : "N/A"; ?></td>
                    <td class="small"><?php echo $u_pro->name; ?></td>
                    <td class="small"><?php echo $app->date." ".$app->time; ?></td>
                    <td class="pe-4"><span class="badge bg-warning text-dark rounded-pill"><?php echo $app->status; ?></span></td>
                  </tr>
                  <?php endforeach; ?>
              <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center py-5 text-muted italic">No hay citas registradas</td>
                  </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm h-100" style="background: #eff6ff;">
      <div class="card-header bg-transparent border-bottom-0 p-4">
        <h5 class="fw-bold mb-0">Rendimiento</h5>
      </div>
      <div class="card-body p-4">
        <div class="text-center py-5">
            <div class="p-4 bg-white rounded-circle shadow-sm d-inline-block mb-4">
                <i class="bi bi-graph-up-arrow fs-1 text-indigo-500"></i>
            </div>
            <h6 class="fw-bold">Monitoreo de Objetivos</h6>
            <p class="text-muted small">Gráficos de rendimiento en desarrollo...</p>
        </div>
      </div>
    </div>
  </div>
</div>
