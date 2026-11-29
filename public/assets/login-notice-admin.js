(function () {
  'use strict';
  var options = window.vpscsLoginNoticeAdmin || {};
  var modal, listNode, statusNode, form, editingId = null, notices = [], mounting = false;

  function escapeHtml(value) {
    var node = document.createElement('div');
    node.textContent = value == null ? '' : String(value);
    return node.innerHTML;
  }

  function token() {
    var keys = Object.keys(localStorage);
    for (var i = 0; i < keys.length; i += 1) {
      if (!/(xboard|vue_naive)[_-]?access[_-]?token$/i.test(keys[i])) continue;
      var raw = localStorage.getItem(keys[i]) || '';
      var parsed = raw;
      try { parsed = JSON.parse(raw); } catch (_) {}
      if (parsed && typeof parsed === 'object') parsed = parsed.value || parsed.token || '';
      var value = String(parsed || '').trim();
      if (value) return value;
    }
    return '';
  }

  function authHeader() {
    var value = token();
    if (!value) return '';
    return /^Bearer\s/i.test(value) ? value : 'Bearer ' + value;
  }

  function api(path, init) {
    init = init || {};
    init.headers = Object.assign({
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'Authorization': authHeader()
    }, init.headers || {});
    return fetch(options.apiBase + '/' + path, init).then(function (response) {
      return response.json().catch(function () { return {}; }).then(function (payload) {
        if (!response.ok) {
          var message = payload.message || payload.error || '请求失败（' + response.status + '）';
          if (payload.errors && typeof payload.errors === 'object') {
            var field = Object.keys(payload.errors)[0];
            var detail = field && payload.errors[field] && payload.errors[field][0];
            if (detail && detail !== message) message = detail;
          }
          throw new Error(message);
        }
        if (payload && payload.status === 'fail') throw new Error(payload.message || '操作失败');
        return Object.prototype.hasOwnProperty.call(payload, 'data') ? payload.data : payload;
      });
    });
  }

  function setStatus(text, isError) {
    if (!statusNode) return;
    statusNode.textContent = text || '';
    statusNode.style.color = isError ? '#ff8a8a' : '#85d7a2';
  }

  function currentPage() {
    return /(^|[#/])notice(?:$|[/?])/.test(location.hash || '');
  }

  function ensureButton() {
    if (!currentPage()) {
      var old = document.getElementById('vpscs-login-notice-open');
      if (old) old.remove();
      return;
    }
    if (document.getElementById('vpscs-login-notice-open')) return;
    // 插在公告管理标题行里，不遮挡原有表格和操作。
    var heading = Array.prototype.find.call(
      document.querySelectorAll('#root h1, #root h2, #root p'),
      function (node) { return /公告/.test(node.textContent || ''); }
    );
    var host = heading && heading.parentElement ? heading.parentElement : document.querySelector('#root main');
    if (!host) return;
    var button = document.createElement('button');
    button.type = 'button';
    button.id = 'vpscs-login-notice-open';
    button.className = 'vpscs-ln-open';
    button.textContent = '登录页公告';
    button.title = '管理用户端与后台登录页下方显示的公告';
    button.addEventListener('click', function () { openModal(); });
    host.appendChild(button);
  }

  function createModal() {
    modal = document.createElement('div');
    modal.id = 'vpscs-login-notice-modal';
    modal.className = 'vpscs-ln-mask';
    modal.innerHTML =
      '<div class="vpscs-ln-dialog" role="dialog" aria-modal="true">' +
        '<header class="vpscs-ln-head"><div><h2>登录页公告</h2><p>这里的内容会同时显示在用户登录页和管理员登录页下方；关闭或未填写内容时自动隐藏。</p></div>' +
          '<button type="button" class="vpscs-ln-close" data-ln-close aria-label="关闭">×</button></header>' +
        '<div class="vpscs-ln-body">' +
          '<section class="vpscs-ln-list"><div class="vpscs-ln-list-head"><strong>公告列表</strong><button type="button" class="vpscs-ln-btn is-primary" data-ln-new>＋ 新增公告</button></div>' +
            '<div class="vpscs-ln-status" data-ln-status></div><div data-ln-list></div></section>' +
          '<form class="vpscs-ln-form" data-ln-form>' +
            '<input type="hidden" name="id">' +
            '<label>标题（中文）<input name="title" maxlength="250" placeholder="例如：系统维护通知"></label>' +
            '<label>内容（中文，支持换行）<textarea name="content" rows="4" placeholder="显示在登录页公告框里的内容"></textarea></label>' +
            '<label>标题（英文，可选）<input name="title_en" maxlength="250" placeholder="Maintenance Notice"></label>' +
            '<label>内容（英文，可选）<textarea name="content_en" rows="4" placeholder="Shown when the login page is in English"></textarea></label>' +
            '<label class="vpscs-ln-check"><input type="checkbox" name="show" checked> 启用显示（关闭后登录页不再显示）</label>' +
            '<div class="vpscs-ln-actions"><button type="submit" class="vpscs-ln-btn is-primary" data-ln-save>保存公告</button>' +
              '<button type="button" class="vpscs-ln-btn" data-ln-cancel>取消编辑</button></div>' +
          '</form>' +
        '</div>' +
      '</div>';
    document.body.appendChild(modal);
    listNode = modal.querySelector('[data-ln-list]');
    statusNode = modal.querySelector('[data-ln-status]');
    form = modal.querySelector('[data-ln-form]');

    modal.addEventListener('click', function (event) {
      if (event.target === modal || event.target.closest('[data-ln-close]')) { closeModal(); return; }
      var button = event.target.closest('button');
      if (!button) return;
      if (button.matches('[data-ln-new]')) { resetForm(); return; }
      if (button.matches('[data-ln-cancel]')) { resetForm(); return; }
      if (button.matches('[data-ln-edit]')) { fillForm(notices.filter(function (n) { return String(n.id) === button.dataset.lnEdit; })[0]); return; }
      if (button.matches('[data-ln-toggle]')) { toggle(String(button.dataset.lnToggle)); return; }
      if (button.matches('[data-ln-delete]')) { remove(String(button.dataset.lnDelete)); return; }
    });
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      save();
    });
  }

  function renderList() {
    if (!listNode) return;
    if (!notices.length) {
      listNode.innerHTML = '<div class="vpscs-ln-empty">还没有登录公告，点「新增公告」创建一条。</div>';
      return;
    }
    listNode.innerHTML = notices.map(function (item) {
      var enabled = !!item.show;
      return '<div class="vpscs-ln-item"><div class="vpscs-ln-item-main">' +
        '<strong>' + escapeHtml(item.title || '未命名公告') + '</strong>' +
        '<span class="vpscs-ln-badge ' + (enabled ? 'is-on' : '') + '">' + (enabled ? '显示中' : '已关闭') + '</span>' +
        '<p>' + escapeHtml(String(item.content || '').replace(/\s+/g, ' ').slice(0, 90)) + '</p></div>' +
        '<div class="vpscs-ln-item-actions">' +
          '<button type="button" class="vpscs-ln-btn" data-ln-edit="' + item.id + '">编辑</button>' +
          '<button type="button" class="vpscs-ln-btn" data-ln-toggle="' + item.id + '">' + (enabled ? '关闭' : '启用') + '</button>' +
          '<button type="button" class="vpscs-ln-btn is-danger" data-ln-delete="' + item.id + '">删除</button>' +
        '</div></div>';
    }).join('');
  }

  function resetForm() {
    editingId = null;
    form.reset();
    form.elements.id.value = '';
    form.elements.show.checked = true;
    setStatus('');
  }

  function fillForm(item) {
    if (!item) return;
    editingId = item.id;
    form.elements.id.value = item.id;
    form.elements.title.value = item.title || '';
    form.elements.content.value = item.content || '';
    form.elements.title_en.value = item.title_en || '';
    form.elements.content_en.value = item.content_en || '';
    form.elements.show.checked = !!item.show;
    setStatus('正在编辑：' + (item.title || '未命名公告'));
    form.elements.title.focus();
  }

  async function load() {
    setStatus('正在加载…');
    try {
      notices = await api('login/fetch') || [];
      renderList();
      setStatus('');
    } catch (error) {
      setStatus('加载失败：' + error.message, true);
    }
  }

  async function save() {
    var payload = {
      id: form.elements.id.value ? Number(form.elements.id.value) : null,
      title: form.elements.title.value.trim(),
      content: form.elements.content.value.trim(),
      title_en: form.elements.title_en.value.trim(),
      content_en: form.elements.content_en.value.trim(),
      show: form.elements.show.checked
    };
    if (!payload.title || !payload.content) { setStatus('标题和内容（中文）不能为空', true); return; }
    setStatus('正在保存…');
    try {
      await api('login/save', { method: 'POST', body: JSON.stringify(payload) });
      resetForm();
      await load();
      setStatus('✅ 已保存，刷新登录页即可看到公告');
    } catch (error) {
      setStatus('保存失败：' + error.message, true);
    }
  }

  async function toggle(id) {
    try {
      await api('login/show', { method: 'POST', body: JSON.stringify({ id: Number(id) }) });
      await load();
    } catch (error) { setStatus('操作失败：' + error.message, true); }
  }

  async function remove(id) {
    if (!window.confirm('确定删除这条登录公告吗？')) return;
    try {
      await api('login/drop', { method: 'POST', body: JSON.stringify({ id: Number(id) }) });
      if (String(editingId) === String(id)) resetForm();
      await load();
      setStatus('已删除');
    } catch (error) { setStatus('删除失败：' + error.message, true); }
  }

  function openModal() {
    if (!modal) createModal();
    modal.style.display = 'flex';
    resetForm();
    load();
  }

  function closeModal() {
    if (modal) modal.style.display = 'none';
  }

  function boot() {
    var root = document.getElementById('root');
    if (root) {
      new MutationObserver(function () {
        if (mounting) return;
        mounting = true;
        requestAnimationFrame(function () { mounting = false; ensureButton(); });
      }).observe(root, { childList: true, subtree: true });
    }
    window.addEventListener('hashchange', ensureButton);
    var pushState = history.pushState;
    if (pushState && !pushState.__vpscsLoginNotice) {
      var wrapped = function () {
        var result = pushState.apply(this, arguments);
        setTimeout(ensureButton, 0);
        return result;
      };
      wrapped.__vpscsLoginNotice = true;
      history.pushState = wrapped;
    }
    ensureButton();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
  else boot();
})();
