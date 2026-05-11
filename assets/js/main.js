// Family Card BD - Main JavaScript

$(document).ready(function () {

  // ===== NAVBAR SCROLL =====
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 50) {
      $('#mainNavbar').addClass('scrolled').css('padding', '8px 0');
    } else {
      $('#mainNavbar').removeClass('scrolled').css('padding', '12px 0');
    }
  });

  // ===== SIDEBAR TOGGLE =====
  $('#sidebarToggle').on('click', function () {
    $('#userSidebar').addClass('show');
    $('#sidebarOverlay').addClass('show');
    $('body').css('overflow', 'hidden');
  });
  $('#sidebarClose, #sidebarOverlay').on('click', function () {
    $('#userSidebar').removeClass('show');
    $('#sidebarOverlay').removeClass('show');
    $('body').css('overflow', '');
  });

  // ===== SHOW/HIDE PASSWORD =====
  $('.toggle-password').on('click', function () {
    var input = $(this).closest('.input-group').find('input');
    var icon = $(this).find('i');
    if (input.attr('type') === 'password') {
      input.attr('type', 'text');
      icon.removeClass('bi-eye').addClass('bi-eye-slash');
    } else {
      input.attr('type', 'password');
      icon.removeClass('bi-eye-slash').addClass('bi-eye');
    }
  });

  // ===== IMAGE PREVIEW =====
  $('.file-input').on('change', function () {
    var file = this.files[0];
    var preview = $(this).closest('.upload-area').find('.upload-preview');
    var label = $(this).closest('.upload-area').find('.upload-label');
    if (file) {
      var reader = new FileReader();
      reader.onload = function (e) {
        preview.attr('src', e.target.result).show();
        label.hide();
      };
      reader.readAsDataURL(file);
    }
  });

  // ===== DRAG & DROP =====
  $('.upload-area').on('dragover', function (e) {
    e.preventDefault();
    $(this).addClass('drag-over');
  }).on('dragleave', function () {
    $(this).removeClass('drag-over');
  }).on('drop', function (e) {
    e.preventDefault();
    $(this).removeClass('drag-over');
    var files = e.originalEvent.dataTransfer.files;
    if (files.length > 0) {
      var input = $(this).find('input[type="file"]')[0];
      input.files = files;
      $(input).trigger('change');
    }
  });

  // ===== DISTRICT SELECTOR =====
  var districts = {
    'ঢাকা': ['ঢাকা','গাজীপুর','নারায়ণগঞ্জ','টাঙ্গাইল','কিশোরগঞ্জ','মানিকগঞ্জ','মুন্সীগঞ্জ','নরসিংদী','ফরিদপুর','রাজবাড়ী','মাদারীপুর','গোপালগঞ্জ','শরীয়তপুর'],
    'চট্টগ্রাম': ['চট্টগ্রাম','কক্সবাজার','রাঙামাটি','বান্দরবান','খাগড়াছড়ি','ফেনী','নোয়াখালী','লক্ষ্মীপুর','চাঁদপুর','কুমিল্লা','ব্রাহ্মণবাড়িয়া'],
    'রাজশাহী': ['রাজশাহী','চাঁপাইনবাবগঞ্জ','নওগাঁ','নাটোর','পাবনা','সিরাজগঞ্জ','বগুড়া','জয়পুরহাট'],
    'খুলনা': ['খুলনা','বাগেরহাট','সাতক্ষীরা','যশোর','ঝিনাইদহ','নড়াইল','মাগুরা','কুষ্টিয়া','চুয়াডাঙ্গা','মেহেরপুর'],
    'বরিশাল': ['বরিশাল','পটুয়াখালী','পিরোজপুর','ঝালকাঠি','বরগুনা','ভোলা'],
    'সিলেট': ['সিলেট','মৌলভীবাজার','হবিগঞ্জ','সুনামগঞ্জ'],
    'রংপুর': ['রংপুর','গাইবান্ধা','নীলফামারী','লালমনিরহাট','কুড়িগ্রাম','ঠাকুরগাঁও','পঞ্চগড়','দিনাজপুর'],
    'ময়মনসিংহ': ['ময়মনসিংহ','জামালপুর','শেরপুর','নেত্রকোণা']
  };

  $('#division').on('change', function () {
    var division = $(this).val();
    var districtSelect = $('#district');
    districtSelect.html('<option value="">জেলা নির্বাচন করুন</option>');
    if (division && districts[division]) {
      $.each(districts[division], function (i, d) {
        districtSelect.append('<option value="' + d + '">' + d + '</option>');
      });
    }
  });

  // ===== SWEETALERT HELPERS =====
  window.showLoading = function (msg) {
    Swal.fire({
      title: msg || 'অপেক্ষা করুন...',
      allowOutsideClick: false,
      allowEscapeKey: false,
      didOpen: function () { Swal.showLoading(); },
      background: '#1e293b',
      color: '#e2e8f0'
    });
  };
  window.showSuccess = function (msg, callback) {
    Swal.fire({
      icon: 'success',
      title: 'সফল!',
      text: msg,
      background: '#1e293b',
      color: '#e2e8f0',
      iconColor: '#10b981',
      confirmButtonColor: '#6366f1',
      confirmButtonText: 'ঠিক আছে'
    }).then(function () { if (callback) callback(); });
  };
  window.showError = function (msg) {
    Swal.fire({
      icon: 'error',
      title: 'ত্রুটি!',
      text: msg,
      background: '#1e293b',
      color: '#e2e8f0',
      iconColor: '#ef4444',
      confirmButtonColor: '#6366f1',
      confirmButtonText: 'ঠিক আছে'
    });
  };
  window.showConfirm = function (title, msg, callback) {
    Swal.fire({
      icon: 'warning',
      title: title,
      text: msg,
      background: '#1e293b',
      color: '#e2e8f0',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#64748b',
      confirmButtonText: 'হ্যাঁ, নিশ্চিত',
      cancelButtonText: 'বাতিল'
    }).then(function (result) { if (result.isConfirmed && callback) callback(); });
  };

  // ===== AJAX FORM SUBMIT HELPER =====
  window.ajaxSubmit = function (form, url, onSuccess) {
    var formData = new FormData(form);
    showLoading();
    $.ajax({
      url: url,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function (res) {
        Swal.close();
        try {
          var data = typeof res === 'string' ? JSON.parse(res) : res;
          if (data.success) {
            if (onSuccess) onSuccess(data);
            else showSuccess(data.message);
          } else {
            showError(data.message || 'একটি ত্রুটি হয়েছে।');
          }
        } catch (e) {
          showError('সার্ভার থেকে অপ্রত্যাশিত সাড়া পাওয়া গেছে।');
        }
      },
      error: function () {
        Swal.close();
        showError('নেটওয়ার্ক ত্রুটি। আবার চেষ্টা করুন।');
      }
    });
  };

  // ===== COUNTER ANIMATION =====
  function animateCounter(el) {
    var target = parseInt($(el).attr('data-target'));
    var duration = 2000;
    var step = target / (duration / 16);
    var current = 0;
    var timer = setInterval(function () {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      $(el).text(Math.floor(current).toLocaleString('bn-BD'));
    }, 16);
  }
  var counterAnimated = false;
  $(window).on('scroll', function () {
    if (!counterAnimated && $('#statsSection').length && $(window).scrollTop() + $(window).height() > $('#statsSection').offset().top) {
      counterAnimated = true;
      $('.counter-val').each(function () { animateCounter(this); });
    }
  });

  // ===== TOOLTIPS =====
  $('[data-bs-toggle="tooltip"]').each(function () {
    new bootstrap.Tooltip(this);
  });

  // ===== AUTO-HIDE ALERTS =====
  setTimeout(function () {
    $('.alert-auto-hide').fadeOut();
  }, 4000);

  // ===== SMOOTH SCROLL =====
  $('a[href^="#"]').on('click', function (e) {
    var target = $($(this).attr('href'));
    if (target.length) {
      e.preventDefault();
      $('html,body').animate({ scrollTop: target.offset().top - 80 }, 600);
    }
  });

  // ===== TABLE SEARCH =====
  $('#tableSearch').on('keyup', function () {
    var val = $(this).val().toLowerCase();
    $('#dataTable tbody tr').filter(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
    });
  });
});
