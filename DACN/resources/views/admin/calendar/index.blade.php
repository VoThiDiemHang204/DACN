@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

  <h2 class="mb-4 fw-bold">📅 Lịch làm việc của Bác sĩ</h2>

  <!-- Bộ lọc + thống kê -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body d-flex flex-wrap gap-3 align-items-end">
      <div>
        <label class="form-label mb-1">Chọn bác sĩ</label>
        <select id="doctorSelect" class="form-select form-select-sm" style="min-width:240px">
          @isset($doctors)
          @foreach($doctors as $d)
          <option value="{{ $d->id }}">Bác sĩ {{ $d->id }} {{ $d->ho_ten ?? '' }} {{ $d->chuyen_khoa ? '(' . $d->chuyen_khoa . ')' : '' }}</option>
          @endforeach
          @endisset
        </select>
      </div>
      <button id="reloadBtn" class="btn btn-sm btn-primary">Làm mới</button>
      
      <!-- Quick links để quản lý lịch -->
      <div class="dropdown ms-auto">
        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
          <i class="fas fa-cog"></i> Quản lý lịch
        </button>
        <ul class="dropdown-menu dropdown-menu-end" id="quickLinks">
          <li><h6 class="dropdown-header">Quản lý lịch cho bác sĩ đã chọn</h6></li>
          <li><a class="dropdown-item" href="#" data-route="lichlamviec"><i class="fas fa-calendar-week"></i> Lịch làm việc</a></li>
          <li><a class="dropdown-item" href="#" data-route="lichnghi"><i class="fas fa-calendar-times"></i> Lịch nghỉ</a></li>
          <li><a class="dropdown-item" href="#" data-route="cadieuchinh"><i class="fas fa-calendar-alt"></i> Ca điều chỉnh</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="{{ route('admin.bac-si.index') }}"><i class="fas fa-user-md"></i> Danh sách bác sĩ</a></li>
        </ul>
      </div>
      
      <span id="statsText" class="fw-semibold small">Không tải được dữ liệu</span>
    </div>
  </div>

  <!-- Calendar -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div id="calendar"></div>
    </div>
  </div>

</div>

<!-- FullCalendar (use unpkg CDN; jsDelivr fallback issues) -->
<link rel="stylesheet" href="https://unpkg.com/fullcalendar@6.1.11/index.global.min.css">
<script src="https://unpkg.com/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="https://unpkg.com/fullcalendar@6.1.11/locales/vi.global.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const doctorSelect = document.getElementById('doctorSelect');
    const reloadBtn = document.getElementById('reloadBtn');
    const statsText = document.getElementById('statsText');

    function getDoctorId() {
      return doctorSelect?.value || (doctorSelect?.options[0]?.value ?? '');
    }

    // Xử lý quick links
    document.querySelectorAll('#quickLinks a[data-route]').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        const route = this.dataset.route;
        const doctorId = getDoctorId();
        if (!doctorId) {
          alert('Vui lòng chọn bác sĩ');
          return;
        }
        const routes = {
          'lichlamviec': `/admin/lich-lam-viec/${doctorId}`,
          'lichnghi': `/admin/lich-nghi/${doctorId}`,
          'cadieuchinh': `/admin/ca-dieu-chinh/${doctorId}`
        };
        if (routes[route]) {
          window.location.href = routes[route];
        }
      });
    });

    function fetchStats() {
      const d = getDoctorId();
      if (!d) {
        statsText.textContent = 'Không tải được dữ liệu';
        return;
      }
      const qs = new URLSearchParams({
        bac_si_id: d,
        date: new Date().toISOString().slice(0, 10)
      }).toString();
      fetch(`{{ route('admin.calendar.api.stats2') }}?${qs}`, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(r => r.ok ? r.json() : Promise.reject())
        .then(x => {
          statsText.textContent = `Thống kê — Hẹn: ${x.appointments} | Giờ làm: ${x.working_hours} | Điều chỉnh: ${x.overrides}`;
        })
        .catch(() => {
          statsText.textContent = 'Không tải được dữ liệu';
        });
    }

    function sourceApi2() {
      return {
        id: 'main',
        url: "{{ route('admin.calendar.api.events2') }}",
        method: 'GET',
        extraParams() {
          return {
            bac_si_id: getDoctorId()
          };
        }
      };
    }

    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
      initialView: 'timeGridWeek',
      locale: 'vi',
      nowIndicator: true,
      editable: true,
      eventOverlap: false,
      eventSources: [sourceApi2()],
      eventDrop(info) {
        const payload = {
          id: info.event.id,
          bac_si_id: info.event.extendedProps?.bac_si_id || Number(getDoctorId()),
          start: info.event.start.toISOString(),
          end: (info.event.end || new Date(info.event.start.getTime() + 30 * 60000)).toISOString(),
          type: info.event.extendedProps?.type || 'lich_hen',
          raw_id: info.event.extendedProps?.raw_id || null
        };
        fetch("{{ route('admin.calendar.api.drag_update') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
          }).then(r => {
            if (!r.ok) info.revert();
            else fetchStats();
          })
          .catch(() => info.revert());
      },
      datesSet() {
        fetchStats();
      }
    });

    calendar.render();
    fetchStats();

    reloadBtn.addEventListener('click', () => {
      calendar.getEventSources().forEach(s => s.remove());
      calendar.addEventSource(sourceApi2());
      calendar.refetchEvents();
      fetchStats();
    });
  });
</script>

@endsection