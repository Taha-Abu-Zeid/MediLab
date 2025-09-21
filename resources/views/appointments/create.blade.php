<!-- @extends('layouts.admin-layout') {{-- غيّرها حسب اسم اللياوت عندك --}}

@section('content')
<section id="appointment" class="appointment section">
  <div class="container section-title">
    <h2>Appointment</h2>
    <p>Book an appointment with your doctor easily</p>
  </div>

  <div class="container">

    {{-- Success --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Errors --}}
    @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('appointments.store') }}" method="POST">
      @csrf

      <div class="row">
        <div class="col-md-4">
          <input type="text" name="patient_name" class="form-control" placeholder="Your Name" required>
        </div>

        <div class="col-md-4">
          <input type="email" name="email" class="form-control" placeholder="Your Email" required>
        </div>

        <div class="col-md-4">
          <input type="tel" name="phone" class="form-control" placeholder="Your Phone" required>
        </div>
      </div>

      <div class="row mt-3">
        <div class="col-md-4">
          <input type="date" name="date" class="form-control" required>
        </div>

        <div class="col-md-4">
          <select name="department_id" id="department" class="form-select" required>
            <option value="">Select Department</option>
            @foreach($departments as $dept)
              <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-4">
          <select name="doctor_id" id="doctor" class="form-select" required>
            <option value="">Select Doctor</option>
            @foreach($doctors as $doc)
              <option value="{{ $doc->id }}" data-department="{{ $doc->department_id }}">
                {{ $doc->name }}
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="mt-3">
        <textarea name="description" class="form-control" rows="5" placeholder="Message (Optional)"></textarea>
      </div>

      <div class="mt-3 text-center">
        <button type="submit" class="btn btn-primary">Book Appointment</button>
      </div>
    </form>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const departmentSelect = document.getElementById('department');
  const doctorSelect = document.getElementById('doctor');

  departmentSelect.addEventListener('change', function() {
    const deptId = Number(this.value);
    for (let option of doctorSelect.options) {
      if (!option.value) continue;
      option.style.display = Number(option.dataset.department) === deptId ? '' : 'none';
    }
    doctorSelect.value = '';
  });

  for (let option of doctorSelect.options) {
    if (!option.value) continue;
    option.style.display = 'none';
  }
});
</script>
@endsection -->
