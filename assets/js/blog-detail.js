/* blog-detail.js
 * Loads one blog from the PHP API into /blog/blog-details/
 * URL format: /blog/blog-details/?slug=my-blog-title
 */
(function () {
  'use strict';

  // API base domain
  var API_BASE = location.hostname.endsWith('weneurafuturetech.com')
    ? 'https://api.weneurafuturetech.com'
    : location.protocol + '//' + location.hostname + ':8000';

  var FALLBACK_IMG = '/assets/img/post-default.png';

  var $ = function (id) { return document.getElementById(id); };

  function esc(str) {
    var d = document.createElement('div');
    d.textContent = str == null ? '' : String(str);
    return d.innerHTML;
  }

  function sanitize(html) {
    var doc = new DOMParser().parseFromString(html || '', 'text/html');
    var allowedTags = ['P', 'BR', 'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'STRONG', 'B', 'EM', 'I', 'U', 'S', 'UL', 'OL', 'LI', 'BLOCKQUOTE', 'A', 'IMG', 'FIGURE', 'FIGCAPTION', 'TABLE', 'THEAD', 'TBODY', 'TR', 'TH', 'TD', 'HR'];
    doc.querySelectorAll('script, style, iframe, object, embed, link, meta, form, svg, math').forEach(function (node) {
      node.remove();
    });

    Array.prototype.slice.call(doc.body.querySelectorAll('*')).forEach(function (node) {
      if (allowedTags.indexOf(node.tagName) === -1) {
        node.replaceWith.apply(node, Array.prototype.slice.call(node.childNodes));
        return;
      }

      Array.prototype.slice.call(node.attributes).forEach(function (attribute) {
        var name = attribute.name.toLowerCase();
        var value = attribute.value.trim();
        if ((node.tagName === 'A' && name === 'href') || (node.tagName === 'IMG' && name === 'src')) {
          try {
            var url = new URL(value, location.origin);
            var safeProtocol = url.protocol === 'http:' || url.protocol === 'https:' ||
              (node.tagName === 'A' && (url.protocol === 'mailto:' || url.protocol === 'tel:'));
            if (!safeProtocol) node.removeAttribute(attribute.name);
          } catch (_) {
            node.removeAttribute(attribute.name);
          }
        } else if (!['alt', 'title', 'width', 'height', 'colspan', 'rowspan'].includes(name)) {
          node.removeAttribute(attribute.name);
        }
      });
    });

    return doc.body.innerHTML;
  }

  function setMeta(selector, value) {
    var el = document.querySelector(selector);
    if (el) el.setAttribute('content', value);
  }

  function showError(message) {
    var hero = $('blogTitle');
    if (hero) hero.textContent = message;
    var banner = document.querySelector('.blog-details-banner');
    if (banner) banner.style.display = 'none';
  }

  function fetchJson(path) {
    return fetch(API_BASE + path, { headers: { Accept: 'application/json' } }).then(function (res) {
      return res.json().catch(function () { return {}; }).then(function (json) {
        if (!res.ok) {
          var err = new Error(json.message || 'Request failed');
          err.status = res.status;
          throw err;
        }
        return json;
      });
    });
  }

  function renderBlog(blog) {
    var title = blog.title || '';
    var image = blog.image || FALLBACK_IMG;

    document.title = title + ' | Weneura Futuretech';
    setMeta('meta[name="description"]', blog.short_description || '');
    setMeta('meta[property="og:title"]', title);
    setMeta('meta[property="og:description"]', blog.short_description || '');
    setMeta('meta[property="og:image"]', image);
    var slug = blog.slug || blog.id;
    var url = location.origin + '/blog/blog-details/?slug=' + encodeURIComponent(slug);
    setMeta('meta[property="og:url"]', url);
    var canonical = document.querySelector('link[rel="canonical"]');
    if (canonical) canonical.setAttribute('href', url);

    $('blogTitle').textContent = title;

    var contentLabel = $('blogContentLabel');
    if (contentLabel) {
      contentLabel.textContent = blog.category_title || '';
      contentLabel.hidden = !blog.category_title;
    }

    var lead = $('blogLead');
    if (lead) {
      lead.textContent = blog.short_description || '';
      lead.hidden = !blog.short_description;
    }

    var content = $('blogContent');
    if (content) content.innerHTML = sanitize(blog.long_description || '');

    var breadcrumbCategory = $('blogBreadcrumbCategory');
    var categorySeparator = $('blogBreadcrumbCategorySeparator');
    var titleSeparator = $('blogBreadcrumbTitleSeparator');
    if (breadcrumbCategory) {
      if (blog.category_title) {
        breadcrumbCategory.textContent = blog.category_title;
        breadcrumbCategory.hidden = false;
        if (categorySeparator) categorySeparator.hidden = false;
        if (titleSeparator) titleSeparator.hidden = false;
      } else {
        breadcrumbCategory.hidden = true;
        if (categorySeparator) categorySeparator.hidden = true;
        if (titleSeparator) titleSeparator.hidden = true;
      }
    }

    var breadcrumbTitle = $('blogBreadcrumbTitle');
    if (breadcrumbTitle) breadcrumbTitle.textContent = title;

    var img = $('blogBanner');
    if (img) {
      img.src = image;
      img.alt = title;
      img.onerror = function () { img.onerror = null; img.src = FALLBACK_IMG; };
    }

  }


  function getSlugOrId() {
    // 1. Check query parameters first (?slug=... or ?id=...)
    var params = new URLSearchParams(location.search);
    if (params.get('slug')) return params.get('slug');
    if (params.get('id')) return params.get('id');

    // 2. Extract slug from clean URL path: /blog/software-developer-system
    var segments = location.pathname.replace(/\/+$/, '').split('/');
    var last = segments.pop();
    if (last && last !== 'blog' && last !== 'blog-details' && last !== 'blog-details.html' && last !== 'index.html') {
      return decodeURIComponent(last);
    }
    return null;
  }

  function init() {
    var identifier = getSlugOrId();
    if (!identifier) { showError('No article selected.'); return; }

    fetchJson('/api/blogs/' + encodeURIComponent(identifier)).then(function (json) {
      if (!json.data) throw new Error('Blog not found');
      renderBlog(json.data);
    }).catch(function (err) {
      showError(err.status === 404 ? 'This article was not found.' : 'Could not load this article. Please try again.');
    });
  }

  document.addEventListener('DOMContentLoaded', init);
})();
