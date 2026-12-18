<div class="modal" id="enquiryModal" role="dialog" aria-modal="true" aria-labelledby="enqTitle">
  <div class="box">
    <button class="close" type="button" aria-label="Close" onclick="closeEnquiry()">×</button>
    <h3 id="enqTitle">Secure your spot</h3>
    <p class="note" style="margin-top:0">Share your details and our admissions team will get back to you.</p>
    <form class="enquiry" method="post" action="{{ route('enquiries.store') }}" data-rs-enquiry-form>
      @csrf
      <label>Full name <input required name="name" autocomplete="name"></label>
      <label>Email <input required type="email" name="email" autocomplete="email"></label>
      <label>Mobile number <input required type="tel" name="phone" autocomplete="tel"></label>
      <label>Programme
        <select required name="course">
          <option value="">Select a programme</option>
          <option value="Arts & Science">Arts &amp; Science</option>
          <option value="Engineering">Engineering</option>
          <option value="Management">Management</option>
        </select>
      </label>
      <label>City <input name="city"></label>
      <button class="btn" type="submit">Submit enquiry</button>
      <div class="rs-form-status" data-rs-enquiry-status style="display:none;"></div>
    </form>
  </div>
</div>
