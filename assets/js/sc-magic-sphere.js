(function(){
  'use strict';

  function safeParse(v){ try{ return JSON.parse(v); }catch(e){ return []; } }

  function getSpeed(name){
    switch(name){
      case 'slow': return 0.002;
      case 'normal': return 0.005;
      case 'fast': return 0.01;
    }
    return 0.01;
  }

  function renderItemHTML(it){
    var content = '';
    if (it.type === 'icon_html' && it.value) {
      content = '<span class="sc-icon-elementor">'+it.value+'</span>';
    } else if (it.type === 'image' && it.value) {
      content = '<img class="sc-letter-image" src="'+it.value+'" alt="'+(it.label||'')+'" style="width:'+ (it.size ? it.size+'px' : '40px') +';height:'+ (it.size ? it.size+'px' : '40px') +';" />';
    } else if (it.type === 'letter' || it.type === 'text') {
      var cls = 'sc-alpha-circle';
      content = '<span class="'+cls+'" style="width:'+(it.size||40)+'px;height:'+(it.size||40)+'px;line-height:'+(it.size||40)+'px;background:'+(it.color||'#ddd')+';color:#fff;border-radius:6px;display:inline-block;text-align:center;font-weight:bold;">' + (it.value||it.label||'') + '</span>';
    } else {
      content = '<span class="sc-letter-text">'+(it.value||it.label||'')+'</span>';
    }

    if (it.link) {
      var target = (it.newtab === 'yes') ? ' target="_blank" rel="noopener"' : '';
      return '<a class="sc-item-link" href="'+it.link+'"'+target+'>'+content+'</a>';
    }
    return content;
  }

  function initNode(node){
    var items = safeParse(node.getAttribute('data-items') || node.dataset.items || '[]');
    var radius = parseInt(node.getAttribute('data-radius') || node.dataset.radius || 150, 10) || 150;
    var fontsize = parseInt(node.getAttribute('data-fontsize') || node.dataset.fontsize || 18, 10) || 18;
    var maxspeed = node.getAttribute('data-maxspeed') || node.dataset.maxspeed || 'fast';
    var textcolor = node.getAttribute('data-textcolor') || node.dataset.textcolor || '#222';
    var hovercolor = node.getAttribute('data-hovercolor') || node.dataset.hovercolor || '#000';
    var googleColors = (window.scGlobalSettings && window.scGlobalSettings.google_colors) || ['#4285F4','#DB4437','#F4B400','#0F9D58','#A142F4','#F05A28'];

    node.innerHTML = '<div class="sc-sphere-inner"></div>';
    var inner = node.querySelector('.sc-sphere-inner');

    items.forEach(function(it, idx){
      it.type = it.type || 'letter';
      it.value = it.value !== undefined ? it.value : it.label || '';
      if (!it.color && (it.type === 'letter' || it.type === 'text')) {
        it.color = googleColors[idx % googleColors.length];
      }
      var html = renderItemHTML(it);
      var wrapper = document.createElement('div');
      wrapper.className = 'sc-magic-sphere-item';
      wrapper.setAttribute('data-idx', idx);
      wrapper.setAttribute('data-enabled', (it.enabled === 0 ? '0' : '1'));
      wrapper.innerHTML = html;
      inner.appendChild(wrapper);
    });

    node.style.setProperty('--sc-font-size', fontsize + 'px');
    node.style.setProperty('--sc-text-color', textcolor);
    node.style.setProperty('--sc-hover-color', hovercolor);

    var $items = Array.prototype.slice.call(inner.querySelectorAll('.sc-magic-sphere-item'));
    $items = $items.filter(function(i){ return i.getAttribute('data-enabled') !== '0'; });
    var count = Math.max(1, $items.length);
    var angleOffset = Math.random() * Math.PI * 2;
    var t = 0;
    var speed = getSpeed(maxspeed);
    var paused = false;
    var reverse = 1;

    function applyTransform(el, a, scaleMultiplier){
      var x = radius * Math.cos(a);
      var y = radius * Math.sin(a) * 0.6;
      var depth = (y + radius) / (2 * radius);
      var scale = (0.6 + 0.4 * depth) * (scaleMultiplier || 1);
      el.style.position = 'absolute';
      el.style.left = '50%';
      el.style.top = '50%';
      el.style.transform = 'translate3d(' + x + 'px,' + y + 'px,0) scale(' + scale + ')';
      el.style.zIndex = Math.round(scale * 100);
    }

    function animate(){
      if (!paused) {
        $items.forEach(function(el, i){
          var a = angleOffset + (i * (2 * Math.PI / count)) + t;
          applyTransform(el, a, 1);
        });
        t += speed * reverse;
      }
      requestAnimationFrame(animate);
    }
    animate();

    $items.forEach(function(el, i){
      el.addEventListener('mouseenter', function(){
        paused = true;
        var a = angleOffset + (i * (2 * Math.PI / count)) + t;
        applyTransform(el, a, 1.4);
        el.classList.add('sc-hover');
      });
      el.addEventListener('mouseleave', function(){
        el.classList.remove('sc-hover');
        paused = false;
        reverse *= -1;
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    var nodes = document.querySelectorAll('.sc-magic-sphere');
    nodes.forEach(function(node){
      initNode(node);
    });
  });

})();
