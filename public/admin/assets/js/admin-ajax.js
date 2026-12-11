(function () {
  'use strict';

  function csrf() {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  }

  function notify(type, message) {
    if (window.toastr && toastr[type]) {
      toastr[type](message);
    } else if (type === 'error') {
      alert(message);
    } else {
      console.log(message);
    }
  }

  function clearErrors(form) {
    form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
    form.querySelectorAll('.js-field-error').forEach(function (el) { el.remove(); });
    var box = form.querySelector('.js-form-errors');
    if (box) { box.classList.add('d-none'); box.innerHTML = ''; }
  }

  function showErrors(form, errors, message) {
    var box = form.querySelector('.js-form-errors');
    var messages = [];
    if (errors && typeof errors === 'object') {
      Object.keys(errors).forEach(function (key) {
        (errors[key] || []).forEach(function (msg) { messages.push(msg); });
        var field = form.querySelector('[name="' + CSS.escape(key) + '"]');
        if (!field) {
          // handle arrays like images.0
          var base = key.split('.')[0];
          field = form.querySelector('[name="' + CSS.escape(base) + '[]"]') || form.querySelector('[name="' + CSS.escape(base) + '"]');
        }
        if (field) {
          field.classList.add('is-invalid');
          var next = field.parentElement && field.parentElement.querySelector('.js-field-error');
          if (!next) {
            var div = document.createElement('div');
            div.className = 'invalid-feedback d-block js-field-error';
            div.textContent = (errors[key] || [])[0] || 'Invalid value';
            field.insertAdjacentElement('afterend', div);
          }
        }
      });
    }
    if (box) {
      if (!messages.length && message) messages.push(message);
      if (messages.length) {
        box.classList.remove('d-none');
        box.innerHTML = '<div class="fw-semibold mb-1">Please fix the following issues:</div><ul class="mb-0 ps-3">' + messages.map(function (m) { return '<li>' + escapeHtml(m) + '</li>'; }).join('') + '</ul>';
      }
    } else if (message) {
      notify('error', message);
    }
  }

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, function (s) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[s];
    });
  }

  function setLoading(btn, loading) {
    if (!btn) return;
    if (loading) {
      btn.dataset.originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Processing...';
    } else {
      btn.disabled = false;
      if (btn.dataset.originalText) btn.innerHTML = btn.dataset.originalText;
    }
  }

  async function request(url, options) {
    options = options || {};
    var headers = options.headers || {};
    headers['X-CSRF-TOKEN'] = csrf();
    headers['X-Requested-With'] = 'XMLHttpRequest';
    headers['Accept'] = 'application/json';
    options.headers = headers;
    var res = await fetch(url, options);
    var contentType = res.headers.get('content-type') || '';
    var data = contentType.includes('application/json') ? await res.json().catch(function(){ return {}; }) : { message: await res.text().catch(function(){ return ''; }) };
    if (!res.ok) {
      var err = new Error(data.message || 'Request failed.');
      err.status = res.status;
      err.data = data;
      throw err;
    }
    return data;
  }

  function reloadDataTables() {
    if (window.jQuery && jQuery.fn && jQuery.fn.DataTable) {
      jQuery('.dataTable').each(function () {
        var dt = jQuery(this).DataTable();
        if (dt && dt.ajax) { dt.ajax.reload(null, false); }
      });
    }
  }

  document.addEventListener('submit', async function (e) {
    var form = e.target.closest('.js-ajax-form');
    if (!form) return;
    e.preventDefault();
    if (form.dataset.submitting === '1') return;

    clearErrors(form);
    var btn = form.querySelector('[type="submit"]');
    form.dataset.submitting = '1';
    setLoading(btn, true);

    try {
      var method = (form.getAttribute('method') || 'POST').toUpperCase();
      var url = form.getAttribute('action');
      var fd = new FormData(form);
      // Ensure method spoofing is respected (Laravel already gets it from _method field)
      var data = await request(url, { method: method, body: fd });
      notify('success', data.message || 'Saved successfully.');

      var redirect = form.dataset.redirect || data.redirect;
      var reset = form.dataset.reset === '1';
      var reloadTable = form.dataset.reloadTable === '1';
      if (redirect) {
        window.location.href = redirect;
        return;
      }
      if (reset) form.reset();
      if (reloadTable) reloadDataTables();
      form.dispatchEvent(new CustomEvent('ajax:success', { detail: data }));
    } catch (err) {
      var data = err.data || {};
      if (err.status === 422) {
        showErrors(form, data.errors || {}, data.message || 'Validation failed.');
      } else {
        notify('error', data.message || err.message || 'Something went wrong.');
      }
      form.dispatchEvent(new CustomEvent('ajax:error', { detail: data }));
    } finally {
      form.dataset.submitting = '0';
      setLoading(btn, false);
    }
  });

  document.addEventListener('click', async function (e) {
    var btn = e.target.closest('.js-ajax-action');
    if (!btn) return;
    e.preventDefault();
    if (btn.dataset.loading === '1') return;

    var url = btn.dataset.url;
    var method = (btn.dataset.method || 'POST').toUpperCase();
    var confirmMsg = btn.dataset.confirm;
    var payload = btn.dataset.payload ? JSON.parse(btn.dataset.payload) : {};

    var doAction = async function () {
      btn.dataset.loading = '1';
      var original = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
      try {
        var fd = new FormData();
        Object.keys(payload).forEach(function (k) { fd.append(k, payload[k]); });
        if (method !== 'GET' && method !== 'POST') { fd.append('_method', method); }
        var data = await request(url, { method: method === 'GET' ? 'GET' : 'POST', body: method === 'GET' ? undefined : fd });
        notify('success', data.message || 'Done.');
        if (btn.dataset.remove) {
          var el = btn.closest(btn.dataset.remove);
          if (el) el.remove();
        }
        if (btn.dataset.redirect) { window.location.href = btn.dataset.redirect; return; }
        if (btn.dataset.reloadTable === '1') reloadDataTables();
        document.dispatchEvent(new CustomEvent('ajax:action-success', { detail: { button: btn, data: data } }));
      } catch (err) {
        var data = err.data || {};
        notify('error', data.message || err.message || 'Action failed.');
      } finally {
        btn.dataset.loading = '0';
        btn.disabled = false;
        btn.innerHTML = original;
      }
    };

    if (confirmMsg && window.Swal && Swal.fire) {
      var result = await Swal.fire({ title: 'Are you sure?', text: confirmMsg, icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes', cancelButtonText: 'Cancel' });
      if (result.isConfirmed) await doAction();
    } else if (confirmMsg) {
      if (window.confirm(confirmMsg)) await doAction();
    } else {
      await doAction();
    }
  });

  // expose for pages
  window.AdminAjax = { request: request, notify: notify, reloadDataTables: reloadDataTables, clearErrors: clearErrors, showErrors: showErrors, setLoading: setLoading };
})();
