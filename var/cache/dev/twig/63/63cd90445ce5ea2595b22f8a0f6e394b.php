<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @WebProfiler/Profiler/ajax_interceptor.html.twig */
class __TwigTemplate_d6d65284ac017ee9d2141d7ba1e4926e extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Profiler/ajax_interceptor.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Profiler/ajax_interceptor.html.twig"));

        // line 1
        if (array_key_exists("excluded_ajax_paths", $context)) {
            // line 3
            yield "<script";
            if ((array_key_exists("csp_script_nonce", $context) && (($tmp = (isset($context["csp_script_nonce"]) || array_key_exists("csp_script_nonce", $context) ? $context["csp_script_nonce"] : (function () { throw new RuntimeError('Variable "csp_script_nonce" does not exist.', 3, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp))) {
                yield " nonce=\"";
                yield (string) $this->escaper->escape((isset($context["csp_script_nonce"]) || array_key_exists("csp_script_nonce", $context) ? $context["csp_script_nonce"] : (function () { throw new RuntimeError('Variable "csp_script_nonce" does not exist.', 3, $this->source); })()), "html", null, true);
                yield "\"";
            }
            yield ">
(function() {
    \"use strict\";

    if (window.SfjsRequestStack) {
        return;
    }

    var ajaxStack = window.SfjsRequestStack = {
        requests: [],
        start: function(stackElement) { this.requests.push(stackElement); },
        finish: function() {}
    };

    var parseUrl = function(url) {
        var a = document.createElement(\x27a\x27);
        a.href = url;

        return a;
    };

    var isSameOrigin = function(url) {
        url = parseUrl(url);

        return url.protocol === location.protocol && url.host === location.host;
    };

    var extractHeaders = function(xhr, stackElement) {
        /* Read all headers to avoid CORS warnings for headers that aren\x27t exposed. */
        var allHeaders = xhr.getAllResponseHeaders();
        var ret;

        if (ret = allHeaders.match(/^x-debug-token:\\s+(.*)\$/im)) {
            stackElement.profile = ret[1];
        }
        if (ret = allHeaders.match(/^x-debug-token-link:\\s+(.*)\$/im)) {
            stackElement.profilerUrl = ret[1];
        }
        if (!isSameOrigin(xhr.responseURL || stackElement.url)) {
            return;
        }
        if (ret = allHeaders.match(/^Symfony-Debug-Toolbar-Replace:\\s+(.*)\$/im)) {
            stackElement.toolbarReplaceFinished = false;
            stackElement.toolbarReplace = \x271\x27 === ret[1];
        }
    };

    if (window.fetch && window.fetch.polyfill === undefined) {
        var oldFetch = window.fetch;
        window.fetch = function () {
            var promise = oldFetch.apply(this, arguments);
            var url = arguments[0];
            var params = arguments[1];
            var paramType = Object.prototype.toString.call(arguments[0]);
            if (paramType === \x27[object Request]\x27) {
                url = arguments[0].url;
                params = {
                    method: arguments[0].method,
                    credentials: arguments[0].credentials,
                    headers: arguments[0].headers,
                    mode: arguments[0].mode,
                    redirect: arguments[0].redirect
                };
            } else {
                url = String(url);
            }
            if (!url.match(new RegExp(";
            // line 69
            yield (string) json_encode((isset($context["excluded_ajax_paths"]) || array_key_exists("excluded_ajax_paths", $context) ? $context["excluded_ajax_paths"] : (function () { throw new RuntimeError('Variable "excluded_ajax_paths" does not exist.', 69, $this->source); })()));
            yield "))) {
                var method = \x27GET\x27;
                if (params && params.method !== undefined) {
                    method = params.method;
                }

                var stackElement = {
                    error: false,
                    url: url,
                    method: method,
                    type: \x27fetch\x27,
                    start: new Date()
                };

                promise.then(function (r) {
                    stackElement.duration = new Date() - stackElement.start;
                    stackElement.error = r.status < 200 || r.status >= 400;
                    stackElement.statusCode = r.status;
                    stackElement.profile = r.headers.get(\x27x-debug-token\x27);
                    stackElement.profilerUrl = r.headers.get(\x27x-debug-token-link\x27);
                    if (isSameOrigin(r.url || url)) {
                        stackElement.toolbarReplaceFinished = false;
                        stackElement.toolbarReplace = \x271\x27 === r.headers.get(\x27Symfony-Debug-Toolbar-Replace\x27);
                    }
                    ajaxStack.finish(stackElement);
                }, function (e){
                    stackElement.error = true;
                    ajaxStack.finish(stackElement);
                });
                ajaxStack.start(stackElement);

                /* The handlers above mark the promise as handled. Return a new one so that the browser still reports the rejections that the app doesn\x27t catch. */
                promise = promise.then();
            }

            return promise;
        };
    }
    if (window.XMLHttpRequest && XMLHttpRequest.prototype.addEventListener) {
        var proxied = XMLHttpRequest.prototype.open;

        XMLHttpRequest.prototype.open = function(method, url, async, user, pass) {
            var self = this;
            url = String(url);

            /* prevent logging AJAX calls to static and inline files, like templates */
            var path = url;
            if (url.slice(0, 1) === \x27/\x27) {
                if (0 === url.indexOf(\x27";
            // line 117
            yield (string) $this->escaper->escape($this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["request"]) || array_key_exists("request", $context) ? $context["request"] : (function () { throw new RuntimeError('Variable "request" does not exist.', 117, $this->source); })()), "basePath", [], "any", false, false, false, 117), "js"), "html", null, true);
            yield "\x27)) {
                    path = url.slice(";
            // line 118
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["request"]) || array_key_exists("request", $context) ? $context["request"] : (function () { throw new RuntimeError('Variable "request" does not exist.', 118, $this->source); })()), "basePath", [], "any", false, false, false, 118)), "html", null, true);
            yield ");
                }
            }
            else if (0 === url.indexOf(\x27";
            // line 121
            yield (string) $this->escaper->escape($this->escaper->escape((CoreExtension::getAttribute($this->env, $this->source, (isset($context["request"]) || array_key_exists("request", $context) ? $context["request"] : (function () { throw new RuntimeError('Variable "request" does not exist.', 121, $this->source); })()), "schemeAndHttpHost", [], "any", false, false, false, 121) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["request"]) || array_key_exists("request", $context) ? $context["request"] : (function () { throw new RuntimeError('Variable "request" does not exist.', 121, $this->source); })()), "basePath", [], "any", false, false, false, 121)), "js"), "html", null, true);
            yield "\x27)) {
                path = url.slice(";
            // line 122
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), (CoreExtension::getAttribute($this->env, $this->source, (isset($context["request"]) || array_key_exists("request", $context) ? $context["request"] : (function () { throw new RuntimeError('Variable "request" does not exist.', 122, $this->source); })()), "schemeAndHttpHost", [], "any", false, false, false, 122) . CoreExtension::getAttribute($this->env, $this->source, (isset($context["request"]) || array_key_exists("request", $context) ? $context["request"] : (function () { throw new RuntimeError('Variable "request" does not exist.', 122, $this->source); })()), "basePath", [], "any", false, false, false, 122))), "html", null, true);
            yield ");
            }

            if (!path.match(new RegExp(";
            // line 125
            yield (string) json_encode((isset($context["excluded_ajax_paths"]) || array_key_exists("excluded_ajax_paths", $context) ? $context["excluded_ajax_paths"] : (function () { throw new RuntimeError('Variable "excluded_ajax_paths" does not exist.', 125, $this->source); })()));
            yield "))) {
                var stackElement = {
                    error: false,
                    url: url,
                    method: method,
                    type: \x27xhr\x27,
                    start: new Date()
                };

                this.addEventListener(\x27readystatechange\x27, function() {
                    if (self.readyState == 4) {
                        stackElement.duration = new Date() - stackElement.start;
                        stackElement.error = self.status < 200 || self.status >= 400;
                        stackElement.statusCode = self.status;
                        extractHeaders(self, stackElement);

                        ajaxStack.finish(stackElement);
                    }
                }, false);

                ajaxStack.start(stackElement);
            }

            proxied.apply(this, Array.prototype.slice.call(arguments));
        };
    }
})();
</script>
";
        }
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@WebProfiler/Profiler/ajax_interceptor.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  200 => 125,  194 => 122,  190 => 121,  184 => 118,  180 => 117,  129 => 69,  55 => 3,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if excluded_ajax_paths is defined %}
{# Line breaks are removed when this template is injected: use \x27/*\x27 comments, never \x27//\x27 comments #}
<script{% if csp_script_nonce is defined and csp_script_nonce %} nonce=\"{{ csp_script_nonce }}\"{% endif %}>
(function() {
    \"use strict\";

    if (window.SfjsRequestStack) {
        return;
    }

    var ajaxStack = window.SfjsRequestStack = {
        requests: [],
        start: function(stackElement) { this.requests.push(stackElement); },
        finish: function() {}
    };

    var parseUrl = function(url) {
        var a = document.createElement(\x27a\x27);
        a.href = url;

        return a;
    };

    var isSameOrigin = function(url) {
        url = parseUrl(url);

        return url.protocol === location.protocol && url.host === location.host;
    };

    var extractHeaders = function(xhr, stackElement) {
        /* Read all headers to avoid CORS warnings for headers that aren\x27t exposed. */
        var allHeaders = xhr.getAllResponseHeaders();
        var ret;

        if (ret = allHeaders.match(/^x-debug-token:\\s+(.*)\$/im)) {
            stackElement.profile = ret[1];
        }
        if (ret = allHeaders.match(/^x-debug-token-link:\\s+(.*)\$/im)) {
            stackElement.profilerUrl = ret[1];
        }
        if (!isSameOrigin(xhr.responseURL || stackElement.url)) {
            return;
        }
        if (ret = allHeaders.match(/^Symfony-Debug-Toolbar-Replace:\\s+(.*)\$/im)) {
            stackElement.toolbarReplaceFinished = false;
            stackElement.toolbarReplace = \x271\x27 === ret[1];
        }
    };

    if (window.fetch && window.fetch.polyfill === undefined) {
        var oldFetch = window.fetch;
        window.fetch = function () {
            var promise = oldFetch.apply(this, arguments);
            var url = arguments[0];
            var params = arguments[1];
            var paramType = Object.prototype.toString.call(arguments[0]);
            if (paramType === \x27[object Request]\x27) {
                url = arguments[0].url;
                params = {
                    method: arguments[0].method,
                    credentials: arguments[0].credentials,
                    headers: arguments[0].headers,
                    mode: arguments[0].mode,
                    redirect: arguments[0].redirect
                };
            } else {
                url = String(url);
            }
            if (!url.match(new RegExp({{ excluded_ajax_paths|json_encode|raw }}))) {
                var method = \x27GET\x27;
                if (params && params.method !== undefined) {
                    method = params.method;
                }

                var stackElement = {
                    error: false,
                    url: url,
                    method: method,
                    type: \x27fetch\x27,
                    start: new Date()
                };

                promise.then(function (r) {
                    stackElement.duration = new Date() - stackElement.start;
                    stackElement.error = r.status < 200 || r.status >= 400;
                    stackElement.statusCode = r.status;
                    stackElement.profile = r.headers.get(\x27x-debug-token\x27);
                    stackElement.profilerUrl = r.headers.get(\x27x-debug-token-link\x27);
                    if (isSameOrigin(r.url || url)) {
                        stackElement.toolbarReplaceFinished = false;
                        stackElement.toolbarReplace = \x271\x27 === r.headers.get(\x27Symfony-Debug-Toolbar-Replace\x27);
                    }
                    ajaxStack.finish(stackElement);
                }, function (e){
                    stackElement.error = true;
                    ajaxStack.finish(stackElement);
                });
                ajaxStack.start(stackElement);

                /* The handlers above mark the promise as handled. Return a new one so that the browser still reports the rejections that the app doesn\x27t catch. */
                promise = promise.then();
            }

            return promise;
        };
    }
    if (window.XMLHttpRequest && XMLHttpRequest.prototype.addEventListener) {
        var proxied = XMLHttpRequest.prototype.open;

        XMLHttpRequest.prototype.open = function(method, url, async, user, pass) {
            var self = this;
            url = String(url);

            /* prevent logging AJAX calls to static and inline files, like templates */
            var path = url;
            if (url.slice(0, 1) === \x27/\x27) {
                if (0 === url.indexOf(\x27{{ request.basePath|e(\x27js\x27) }}\x27)) {
                    path = url.slice({{ request.basePath|length }});
                }
            }
            else if (0 === url.indexOf(\x27{{ (request.schemeAndHttpHost ~ request.basePath)|e(\x27js\x27) }}\x27)) {
                path = url.slice({{ (request.schemeAndHttpHost ~ request.basePath)|length }});
            }

            if (!path.match(new RegExp({{ excluded_ajax_paths|json_encode|raw }}))) {
                var stackElement = {
                    error: false,
                    url: url,
                    method: method,
                    type: \x27xhr\x27,
                    start: new Date()
                };

                this.addEventListener(\x27readystatechange\x27, function() {
                    if (self.readyState == 4) {
                        stackElement.duration = new Date() - stackElement.start;
                        stackElement.error = self.status < 200 || self.status >= 400;
                        stackElement.statusCode = self.status;
                        extractHeaders(self, stackElement);

                        ajaxStack.finish(stackElement);
                    }
                }, false);

                ajaxStack.start(stackElement);
            }

            proxied.apply(this, Array.prototype.slice.call(arguments));
        };
    }
})();
</script>
{% endif %}
", "@WebProfiler/Profiler/ajax_interceptor.html.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\symfony\\web-profiler-bundle\\Resources\\views\\Profiler\\ajax_interceptor.html.twig");
    }
}
