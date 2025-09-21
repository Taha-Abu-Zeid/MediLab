<section id="appointment" class="appointment section">

    <div class="container section-title" data-aos="fade-up">
        <h2>Appointment</h2>
        <p>Schedule your appointment with our doctors</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <form action="{{ route('appointments.store') }}" method="POST" class="php-email-form">
            @csrf
            <div class="row">
                <div class="col-md-4 form-group">
                    <input type="text" name="patient_name" class="form-control" placeholder="Your Name" required>
                    @error('patient_name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-4 form-group mt-3 mt-md-0">
                    <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-4 form-group mt-3 mt-md-0">
                    <input type="tel" name="phone" class="form-control" placeholder="Your Phone" required>
                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group mt-3">
                    <input type="datetime-local" name="date" class="form-control" required>
                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-4 form-group mt-3">
                    <select name="department_id" id="department" class="form-select" required>
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-4 form-group mt-3">
                    <select name="doctor_id" id="doctor" class="form-select" required>
                        <option value="">Select Doctor</option>
                    </select>
                    @error('doctor_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group mt-3">
                <textarea class="form-control" name="description" rows="5" placeholder="Message (Optional)"></textarea>
                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mt-3 text-center">
                <div class="loading" style="display:none;">Loading</div>
                <div class="error-message text-danger"></div>
                @if(session('success'))
                    <div class="sent-message">{{ session('success') }}</div>
                @endif
                <button type="submit">Make an Appointment</button>
            </div>
        </form>

    </div>

</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#department').on('change', function() {
    var deptId = $(this).val();
    $('#doctor').empty().append('<option value="">Loading...</option>');
    if(deptId) {
        $.ajax({
            url: '/doctors/' + deptId,
            type: 'GET',
            success: function(data) {
                $('#doctor').empty().append('<option value="">Select Doctor</option>');
                $.each(data, function(key, value){
                    $('#doctor').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                });
            },
            error: function() {
                $('#doctor').empty().append('<option value="">Unable to load doctors</option>');
            }
        });
    } else {
        $('#doctor').empty().append('<option value="">Select Doctor</option>');
    }
});
</script>
