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

/* @WebProfiler/Collector/key_management.html.twig */
class __TwigTemplate_6ebec738b40b16392f712fd7eece18a6 extends Template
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

        $this->blocks = [
            'stylesheets' => [$this, 'block_stylesheets'],
            'toolbar' => [$this, 'block_toolbar'],
            'menu' => [$this, 'block_menu'],
            'panel' => [$this, 'block_panel'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Collector/key_management.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@WebProfiler/Collector/key_management.html.twig"));

        $this->parent = $this->load("@WebProfiler/Profiler/layout.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 4
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "

    <style>
        .sf-profiler-kms .kms-detail {
            display: block;
            font-size: 12px;
        }
        .sf-profiler-kms .kms-ops .badge {
            margin-right: 4px;
            white-space: nowrap;
        }
        .sf-profiler-kms .kms-keys {
            font-size: 12px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 24
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_toolbar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "toolbar"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "toolbar"));

        // line 25
        yield "    ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 25, $this->source); })()), "operationCount", [], "any", false, false, false, 25)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "        ";
            $context["icon"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 27
                yield "            ";
                yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/key-management.svg");
                yield "
            <span class=\"sf-toolbar-value\">";
                // line 28
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 28, $this->source); })()), "kmsCallCount", [], "any", false, false, false, 28), "html", null, true);
                yield "</span>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 30
            yield "
        ";
            // line 31
            $context["text"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 32
                yield "            <div class=\"sf-toolbar-info-piece\">
                <b>KMS round trips</b>
                <span class=\"sf-toolbar-status\">";
                // line 34
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 34, $this->source); })()), "kmsCallCount", [], "any", false, false, false, 34), "html", null, true);
                yield "</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Operations</b>
                <span class=\"sf-toolbar-status\">";
                // line 38
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 38, $this->source); })()), "operationCount", [], "any", false, false, false, 38), "html", null, true);
                yield "</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Keys and scopes</b>
                <span class=\"sf-toolbar-status\">";
                // line 42
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 42, $this->source); })()), "keys", [], "any", false, false, false, 42)), "html", null, true);
                yield "</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Errors</b>
                <span class=\"sf-toolbar-status ";
                // line 46
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 46, $this->source); })()), "errorCount", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("sf-toolbar-status-red") : (""));
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 46, $this->source); })()), "errorCount", [], "any", false, false, false, 46), "html", null, true);
                yield "</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Total time</b>
                <span>";
                // line 50
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%.2f", (CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 50, $this->source); })()), "totalTime", [], "any", false, false, false, 50) * 1000)), "html", null, true);
                yield " <span class=\"unit\">ms</span></span>
            </div>
        ";
                return; yield;
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 53
            yield "
        ";
            // line 54
            yield (string) Twig\Extension\CoreExtension::include($this->env, $context, "@WebProfiler/Profiler/toolbar_item.html.twig", ["link" => (isset($context["profiler_url"]) || array_key_exists("profiler_url", $context) ? $context["profiler_url"] : (function () { throw new RuntimeError('Variable "profiler_url" does not exist.', 54, $this->source); })()), "status" => (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 54, $this->source); })()), "errorCount", [], "any", false, false, false, 54)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("red") : (""))]);
            yield "
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 58
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "menu"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "menu"));

        // line 59
        yield "    <span class=\"label ";
        yield (string) (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 59, $this->source); })()), "operationCount", [], "any", false, false, false, 59) == 0)) ? ("disabled") : (""));
        yield "\">
        <span class=\"icon\" aria-hidden=\"true\">";
        // line 60
        yield (string) Twig\Extension\CoreExtension::source($this->env, "@WebProfiler/Icon/key-management.svg");
        yield "</span>
        <strong>Key Management</strong>
        ";
        // line 62
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 62, $this->source); })()), "operationCount", [], "any", false, false, false, 62)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 63
            yield "            <span class=\"count\">
                <span>";
            // line 64
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 64, $this->source); })()), "operationCount", [], "any", false, false, false, 64), "html", null, true);
            yield "</span>
            </span>
        ";
        }
        // line 67
        yield "    </span>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 70
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_panel(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "panel"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "panel"));

        // line 71
        yield "    <h2>Key Management</h2>

    ";
        // line 73
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 73, $this->source); })()), "operationCount", [], "any", false, false, false, 73) == 0)) {
            // line 74
            yield "        <div class=\"empty empty-panel\">
            <p>Nothing was encrypted or decrypted.</p>
        </div>

        ";
            // line 78
            yield (string) $this->getMacroNamespace()->call("render_clients", [(isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 78, $this->source); })())], $context, 78, $this->source);
            yield "
    ";
        } else {
            // line 80
            yield "        <div class=\"metrics\">
            <div class=\"metric\">
                <span class=\"value\">";
            // line 82
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 82, $this->source); })()), "kmsCallCount", [], "any", false, false, false, 82), "html", null, true);
            yield "</span>
                <span class=\"label\">KMS round trips</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
            // line 86
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 86, $this->source); })()), "operationCount", [], "any", false, false, false, 86), "html", null, true);
            yield "</span>
                <span class=\"label\">Operations</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
            // line 90
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 90, $this->source); })()), "keys", [], "any", false, false, false, 90)), "html", null, true);
            yield "</span>
                <span class=\"label\">Keys and scopes</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
            // line 94
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 94, $this->source); })()), "errorCount", [], "any", false, false, false, 94), "html", null, true);
            yield "</span>
                <span class=\"label\">Errors</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
            // line 98
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%.2f", (CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 98, $this->source); })()), "totalTime", [], "any", false, false, false, 98) * 1000)), "html", null, true);
            yield " <span class=\"unit\">ms</span></span>
                <span class=\"label\">Total time</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">";
            // line 102
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%.2f", (CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 102, $this->source); })()), "kmsTime", [], "any", false, false, false, 102) * 1000)), "html", null, true);
            yield " <span class=\"unit\">ms</span></span>
                <span class=\"label\">Spent in a KMS</span>
            </div>
        </div>

        <div class=\"sf-tabs sf-profiler-kms\">
            <div class=\"tab\">
                <h3 class=\"tab-title\">By caller <span class=\"badge\">";
            // line 109
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 109, $this->source); })()), "callers", [], "any", false, false, false, 109)), "html", null, true);
            yield "</span></h3>

                <div class=\"tab-content\">
                    <p class=\"text-muted\">What each piece of code asked for, whatever the number of values it went through.</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Caller</th>
                                <th>Operations</th>
                                <th>KMS</th>
                                <th>Keys and scopes</th>
                                <th>Bytes</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
            // line 126
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 126, $this->source); })()), "callers", [], "any", false, false, false, 126));
            foreach ($context['_seq'] as $context["_key"] => $context["caller"]) {
                // line 127
                yield "                                <tr>
                                    <td>
                                        ";
                // line 129
                yield (string) $this->getMacroNamespace()->call("render_caller", [$context["caller"]], $context, 129, $this->source);
                yield "
                                        ";
                // line 130
                yield (string) $this->getMacroNamespace()->call("render_error", [$context["caller"]], $context, 130, $this->source);
                yield "
                                    </td>
                                    <td class=\"kms-ops\">";
                // line 132
                yield (string) $this->getMacroNamespace()->call("render_operations", [$context["caller"]], $context, 132, $this->source);
                yield "</td>
                                    <td class=\"nowrap ";
                // line 133
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "layers", [], "any", false, false, false, 133), "kms", [], "any", false, false, false, 133)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : ("text-muted"));
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "layers", [], "any", false, false, false, 133), "kms", [], "any", false, false, false, 133), "html", null, true);
                yield "</td>
                                    <td>
                                        <ul class=\"kms-keys\">
                                            ";
                // line 136
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "keys", [], "any", false, false, false, 136), 0, 6));
                foreach ($context['_seq'] as $context["_key"] => $context["key"]) {
                    // line 137
                    yield "                                                <li><code>";
                    yield (string) $this->escaper->escape($context["key"], "html", null, true);
                    yield "</code></li>
                                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['key'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 139
                yield "                                            ";
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "keys", [], "any", false, false, false, 139)) > 6)) {
                    // line 140
                    yield "                                                <li class=\"text-muted\">and ";
                    yield (string) $this->escaper->escape((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "keys", [], "any", false, false, false, 140)) - 6), "html", null, true);
                    yield " more</li>
                                            ";
                }
                // line 142
                yield "                                        </ul>
                                    </td>
                                    <td class=\"nowrap\">";
                // line 144
                yield (string) $this->getMacroNamespace()->call("render_bytes", [CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "in", [], "any", false, false, false, 144)], $context, 144, $this->source);
                yield " &rarr; ";
                yield (string) $this->getMacroNamespace()->call("render_bytes", [CoreExtension::getAttribute($this->env, $this->source, $context["caller"], "out", [], "any", false, false, false, 144)], $context, 144, $this->source);
                yield "</td>
                                    <td class=\"nowrap\">";
                // line 145
                yield (string) $this->getMacroNamespace()->call("render_time", [$context["caller"]], $context, 145, $this->source);
                yield "</td>
                                </tr>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['caller'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 148
            yield "                        </tbody>
                    </table>
                </div>
            </div>

            <div class=\"tab\">
                <h3 class=\"tab-title\">By key <span class=\"badge\">";
            // line 154
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 154, $this->source); })()), "keys", [], "any", false, false, false, 154)), "html", null, true);
            yield "</span></h3>

                <div class=\"tab-content\">
                    <p class=\"text-muted\">What each master key, scope and data key was used for. A scope reusing one data key over many payloads is a store doing its job.</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Operations</th>
                                <th>KMS</th>
                                <th>Data keys</th>
                                <th>Bytes</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
            // line 171
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 171, $this->source); })()), "keys", [], "any", false, false, false, 171));
            foreach ($context['_seq'] as $context["_key"] => $context["key"]) {
                // line 172
                yield "                                <tr>
                                    <td>
                                        <code>";
                // line 174
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["key"], "label", [], "any", false, false, false, 174), "html", null, true);
                yield "</code>
                                        <span class=\"kms-detail text-muted\">
                                            ";
                // line 176
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["key"], "kind", [], "any", false, false, false, 176), ["_" => " "]), "html", null, true);
                // line 177
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["key"], "backends", [], "any", false, false, false, 177));
                foreach ($context['_seq'] as $context["_key"] => $context["backend"]) {
                    yield " &bull; ";
                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::last($this->env->getCharset(), Twig\Extension\CoreExtension::split($this->env->getCharset(), $context["backend"], "\\")), "html", null, true);
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['backend'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 178
                yield "                                        </span>
                                        ";
                // line 179
                yield (string) $this->getMacroNamespace()->call("render_error", [$context["key"]], $context, 179, $this->source);
                yield "
                                    </td>
                                    <td class=\"kms-ops\">
                                        ";
                // line 182
                yield (string) $this->getMacroNamespace()->call("render_operations", [$context["key"]], $context, 182, $this->source);
                yield "
                                        ";
                // line 183
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["key"], "aad", [], "any", false, false, false, 183)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 184
                    yield "                                            <span class=\"kms-detail text-muted\">";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["key"], "aad", [], "any", false, false, false, 184), "html", null, true);
                    yield " with an AAD</span>
                                        ";
                }
                // line 186
                yield "                                    </td>
                                    <td class=\"nowrap ";
                // line 187
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["key"], "layers", [], "any", false, false, false, 187), "kms", [], "any", false, false, false, 187)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : ("text-muted"));
                yield "\">
                                        ";
                // line 188
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["key"], "layers", [], "any", false, false, false, 188), "kms", [], "any", false, false, false, 188), "html", null, true);
                yield "
                                        <span class=\"kms-detail text-muted\">";
                // line 189
                yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["key"], "origins", [], "any", false, false, false, 189), "bridge", [], "any", false, false, false, 189)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bridge") : ("core"));
                yield "</span>
                                    </td>
                                    <td>
                                        ";
                // line 192
                if (Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["key"], "data_keys", [], "any", false, false, false, 192))) {
                    // line 193
                    yield "                                            <span class=\"text-muted\">&ndash;</span>
                                        ";
                } else {
                    // line 195
                    yield "                                            <ul class=\"kms-keys\">
                                                ";
                    // line 196
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["key"], "data_keys", [], "any", false, false, false, 196));
                    foreach ($context['_seq'] as $context["_key"] => $context["reference"]) {
                        // line 197
                        yield "                                                    <li><code>";
                        yield (string) $this->escaper->escape($context["reference"], "html", null, true);
                        yield "</code></li>
                                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['reference'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 199
                    yield "                                            </ul>
                                        ";
                }
                // line 201
                yield "                                    </td>
                                    <td class=\"nowrap\">";
                // line 202
                yield (string) $this->getMacroNamespace()->call("render_bytes", [CoreExtension::getAttribute($this->env, $this->source, $context["key"], "in", [], "any", false, false, false, 202)], $context, 202, $this->source);
                yield " &rarr; ";
                yield (string) $this->getMacroNamespace()->call("render_bytes", [CoreExtension::getAttribute($this->env, $this->source, $context["key"], "out", [], "any", false, false, false, 202)], $context, 202, $this->source);
                yield "</td>
                                    <td class=\"nowrap\">";
                // line 203
                yield (string) $this->getMacroNamespace()->call("render_time", [$context["key"]], $context, 203, $this->source);
                yield "</td>
                                </tr>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['key'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 206
            yield "                        </tbody>
                    </table>
                </div>
            </div>

            <div class=\"tab\">
                <h3 class=\"tab-title\">Services <span class=\"badge\">";
            // line 212
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::reduce($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->getChecker()->isSandboxed($this->source), CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 212, $this->source); })()), "services", [], "any", false, false, false, 212), function ($__total__, $__services__) use ($context, $macros) { $context["total"] = $__total__; $context["services"] = $__services__; return ((isset($context["total"]) || array_key_exists("total", $context) ? $context["total"] : (function () { throw new RuntimeError('Variable "total" does not exist.', 212, $this->source); })()) + Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["services"]) || array_key_exists("services", $context) ? $context["services"] : (function () { throw new RuntimeError('Variable "services" does not exist.', 212, $this->source); })()))); }, 0), "html", null, true);
            yield "</span></h3>

                <div class=\"tab-content\">
                    <p class=\"text-muted\">Which configured service did the work. The origin is read from the backend class: a bridge reaches a provider, core is one of the backends the component ships, which may still load its key material from elsewhere.</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Layer</th>
                                <th>Service</th>
                                <th>Class</th>
                                <th>Origin</th>
                                <th>Operations</th>
                                <th>Time</th>
                                <th>Errors</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
            // line 230
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 230, $this->source); })()), "services", [], "any", false, false, false, 230));
            foreach ($context['_seq'] as $context["layer"] => $context["services"]) {
                // line 231
                yield "                                ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable($context["services"]);
                foreach ($context['_seq'] as $context["name"] => $context["service"]) {
                    // line 232
                    yield "                                    <tr>
                                        <td class=\"nowrap\">";
                    // line 233
                    yield (string) $this->escaper->escape($context["layer"], "html", null, true);
                    yield "</td>
                                        <td class=\"nowrap\">";
                    // line 234
                    yield (string) $this->escaper->escape($context["name"], "html", null, true);
                    yield "</td>
                                        <td><code>";
                    // line 235
                    yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["service"], "backend", [], "any", true, true, false, 235)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["service"], "backend", [], "any", false, false, false, 235), "(unknown)")) : ("(unknown)")), "html", null, true);
                    yield "</code></td>
                                        <td class=\"nowrap\">";
                    // line 236
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["service"], "origins", [], "any", false, false, false, 236), "bridge", [], "any", false, false, false, 236)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("bridge") : ("core"));
                    yield "</td>
                                        <td class=\"nowrap\">";
                    // line 237
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["service"], "ops", [], "any", false, false, false, 237), "html", null, true);
                    yield "</td>
                                        <td class=\"nowrap\">";
                    // line 238
                    yield (string) $this->getMacroNamespace()->call("render_time", [$context["service"]], $context, 238, $this->source);
                    yield "</td>
                                        <td class=\"nowrap ";
                    // line 239
                    yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["service"], "errors", [], "any", false, false, false, 239)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("text-danger") : (""));
                    yield "\">";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["service"], "errors", [], "any", false, false, false, 239), "html", null, true);
                    yield "</td>
                                    </tr>
                                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['name'], $context['service'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 242
                yield "                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['layer'], $context['services'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 243
            yield "                        </tbody>
                    </table>

                    ";
            // line 246
            yield (string) $this->getMacroNamespace()->call("render_clients", [(isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 246, $this->source); })())], $context, 246, $this->source);
            yield "
                </div>
            </div>
        </div>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "render_time" => new \Twig\TwigMacro("render_time", function ($group = null, ...$varargs): string|Markup {
                // line 253
                $macros = $this->macros;
                $context = [
                    "group" => $group,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_time"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_time"));

                    // line 254
                    $context["average"] = ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 254, $this->source); })()), "time", [], "any", false, false, false, 254) * 1000) / CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 254, $this->source); })()), "ops", [], "any", false, false, false, 254));
                    // line 255
                    yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%.2f", (CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 255, $this->source); })()), "time", [], "any", false, false, false, 255) * 1000)), "html", null, true);
                    yield " ms
    <span class=\"kms-detail text-muted\">";
                    // line 257
                    if (((isset($context["average"]) || array_key_exists("average", $context) ? $context["average"] : (function () { throw new RuntimeError('Variable "average" does not exist.', 257, $this->source); })()) < 0.01)) {
                        // line 258
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%.0f", ((isset($context["average"]) || array_key_exists("average", $context) ? $context["average"] : (function () { throw new RuntimeError('Variable "average" does not exist.', 258, $this->source); })()) * 1000)), "html", null, true);
                        yield " &micro;s / operation";
                    } else {
                        // line 260
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::sprintf("%.2f", (isset($context["average"]) || array_key_exists("average", $context) ? $context["average"] : (function () { throw new RuntimeError('Variable "average" does not exist.', 260, $this->source); })())), "html", null, true);
                        yield " ms / operation";
                    }
                    // line 262
                    yield "</span>
";
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["group" => false], false),
            "render_operations" => new \Twig\TwigMacro("render_operations", function ($group = null, ...$varargs): string|Markup {
                // line 265
                $macros = $this->macros;
                $context = [
                    "group" => $group,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_operations"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_operations"));

                    // line 266
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 266, $this->source); })()), "operations", [], "any", false, false, false, 266));
                    foreach ($context['_seq'] as $context["operation"] => $context["count"]) {
                        // line 267
                        yield "<span class=\"badge\">";
                        yield (string) $this->escaper->escape($context["count"], "html", null, true);
                        yield " ";
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace($context["operation"], ["_" => " "]), "html", null, true);
                        yield "</span>";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['operation'], $context['count'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["group" => false], false),
            "render_error" => new \Twig\TwigMacro("render_error", function ($group = null, ...$varargs): string|Markup {
                // line 271
                $macros = $this->macros;
                $context = [
                    "group" => $group,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_error"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_error"));

                    // line 272
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 272, $this->source); })()), "error", [], "any", false, false, false, 272)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 273
                        yield "<span class=\"kms-detail text-danger\">";
                        // line 274
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 274, $this->source); })()), "errors", [], "any", false, false, false, 274), "html", null, true);
                        yield " &times; ";
                        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::last($this->env->getCharset(), Twig\Extension\CoreExtension::split($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 274, $this->source); })()), "error", [], "any", false, false, false, 274), "class", [], "any", false, false, false, 274), "\\")), "html", null, true);
                        yield ": ";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["group"]) || array_key_exists("group", $context) ? $context["group"] : (function () { throw new RuntimeError('Variable "group" does not exist.', 274, $this->source); })()), "error", [], "any", false, false, false, 274), "message", [], "any", false, false, false, 274), "html", null, true);
                        // line 275
                        yield "</span>";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["group" => false], false),
            "render_clients" => new \Twig\TwigMacro("render_clients", function ($collector = null, ...$varargs): string|Markup {
                // line 279
                $macros = $this->macros;
                $context = [
                    "collector" => $collector,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_clients"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_clients"));

                    // line 280
                    yield "    ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 280, $this->source); })()), "clients", [], "any", false, false, false, 280)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 281
                        yield "        <h3>Configured clients</h3>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                ";
                        // line 291
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 291, $this->source); })()), "clients", [], "any", false, false, false, 291));
                        foreach ($context['_seq'] as $context["_key"] => $context["name"]) {
                            // line 292
                            yield "                    <tr>
                        <td class=\"nowrap\">";
                            // line 293
                            yield (string) $this->escaper->escape($context["name"], "html", null, true);
                            yield "</td>
                        <td class=\"nowrap\">";
                            // line 294
                            yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["collector"] ?? null), "services", [], "any", false, true, false, 294), "kms", [], "any", false, true, false, 294), $context["name"], [], "array", false, true, false, 294), "ops", [], "any", true, true, false, 294)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["collector"]) || array_key_exists("collector", $context) ? $context["collector"] : (function () { throw new RuntimeError('Variable "collector" does not exist.', 294, $this->source); })()), "services", [], "any", false, false, false, 294), "kms", [], "any", false, false, false, 294), $context["name"], [], "array", false, false, false, 294), "ops", [], "any", false, false, false, 294), 0)) : (0)), "html", null, true);
                            yield "</td>
                    </tr>
                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['name'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                        // line 297
                        yield "            </tbody>
        </table>
    ";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["collector" => false], false),
            "render_bytes" => new \Twig\TwigMacro("render_bytes", function ($bytes = null, ...$varargs): string|Markup {
                // line 302
                $macros = $this->macros;
                $context = [
                    "bytes" => $bytes,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_bytes"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_bytes"));

                    // line 303
                    if (((null === (isset($context["bytes"]) || array_key_exists("bytes", $context) ? $context["bytes"] : (function () { throw new RuntimeError('Variable "bytes" does not exist.', 303, $this->source); })())) || ((isset($context["bytes"]) || array_key_exists("bytes", $context) ? $context["bytes"] : (function () { throw new RuntimeError('Variable "bytes" does not exist.', 303, $this->source); })()) == 0))) {
                        // line 304
                        yield "<span class=\"text-muted\">&ndash;</span>";
                    } elseif ((                    // line 305
(isset($context["bytes"]) || array_key_exists("bytes", $context) ? $context["bytes"] : (function () { throw new RuntimeError('Variable "bytes" does not exist.', 305, $this->source); })()) < 1024)) {
                        // line 306
                        yield (string) $this->escaper->escape((isset($context["bytes"]) || array_key_exists("bytes", $context) ? $context["bytes"] : (function () { throw new RuntimeError('Variable "bytes" does not exist.', 306, $this->source); })()), "html", null, true);
                        yield " B";
                    } else {
                        // line 308
                        yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(((isset($context["bytes"]) || array_key_exists("bytes", $context) ? $context["bytes"] : (function () { throw new RuntimeError('Variable "bytes" does not exist.', 308, $this->source); })()) / 1024), 1), "html", null, true);
                        yield " KiB";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["bytes" => false], false),
            "render_caller" => new \Twig\TwigMacro("render_caller", function ($caller = null, ...$varargs): string|Markup {
                // line 312
                $macros = $this->macros;
                $context = [
                    "caller" => $caller,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_caller"));

                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "render_caller"));

                    // line 313
                    if ((null === CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 313, $this->source); })()), "file", [], "any", false, false, false, 313))) {
                        // line 314
                        yield "<span class=\"text-muted\">unknown</span>";
                    } else {
                        // line 316
                        $context["link"] = $this->extensions['Symfony\Bundle\WebProfilerBundle\Profiler\CodeExtension']->getFileLink(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 316, $this->source); })()), "file", [], "any", false, false, false, 316), CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 316, $this->source); })()), "line", [], "any", false, false, false, 316));
                        // line 317
                        if ((($tmp = (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 317, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 318
                            yield "<a href=\"";
                            yield (string) $this->escaper->escape((isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 318, $this->source); })()), "html", null, true);
                            yield "\" title=\"";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 318, $this->source); })()), "file", [], "any", false, false, false, 318), "html", null, true);
                            yield "\">";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 318, $this->source); })()), "name", [], "any", false, false, false, 318), "html", null, true);
                            yield "</a>";
                        } else {
                            // line 320
                            yield "<abbr title=\"";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 320, $this->source); })()), "file", [], "any", false, false, false, 320), "html", null, true);
                            yield "\">";
                            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 320, $this->source); })()), "name", [], "any", false, false, false, 320), "html", null, true);
                            yield "</abbr>";
                        }
                        // line 322
                        yield "<span class=\"kms-detail text-muted\">line ";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["caller"]) || array_key_exists("caller", $context) ? $context["caller"] : (function () { throw new RuntimeError('Variable "caller" does not exist.', 322, $this->source); })()), "line", [], "any", false, false, false, 322), "html", null, true);
                        yield "</span>";
                    }
                    
                    $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

                    
                    $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

                    return; yield;
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["caller" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@WebProfiler/Collector/key_management.html.twig";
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
        return array (  946 => 322,  939 => 320,  930 => 318,  928 => 317,  926 => 316,  923 => 314,  921 => 313,  905 => 312,  891 => 308,  887 => 306,  885 => 305,  883 => 304,  881 => 303,  865 => 302,  850 => 297,  840 => 294,  836 => 293,  833 => 292,  829 => 291,  817 => 281,  814 => 280,  798 => 279,  785 => 275,  779 => 274,  777 => 273,  775 => 272,  759 => 271,  738 => 267,  734 => 266,  718 => 265,  705 => 262,  701 => 260,  697 => 258,  695 => 257,  691 => 255,  689 => 254,  673 => 253,  652 => 246,  647 => 243,  640 => 242,  628 => 239,  624 => 238,  620 => 237,  616 => 236,  612 => 235,  608 => 234,  604 => 233,  601 => 232,  596 => 231,  592 => 230,  571 => 212,  563 => 206,  553 => 203,  547 => 202,  544 => 201,  540 => 199,  530 => 197,  526 => 196,  523 => 195,  519 => 193,  517 => 192,  511 => 189,  507 => 188,  503 => 187,  500 => 186,  494 => 184,  492 => 183,  488 => 182,  482 => 179,  479 => 178,  468 => 177,  466 => 176,  461 => 174,  457 => 172,  453 => 171,  433 => 154,  425 => 148,  415 => 145,  409 => 144,  405 => 142,  399 => 140,  396 => 139,  386 => 137,  382 => 136,  374 => 133,  370 => 132,  365 => 130,  361 => 129,  357 => 127,  353 => 126,  333 => 109,  323 => 102,  316 => 98,  309 => 94,  302 => 90,  295 => 86,  288 => 82,  284 => 80,  279 => 78,  273 => 74,  271 => 73,  267 => 71,  254 => 70,  242 => 67,  236 => 64,  233 => 63,  231 => 62,  226 => 60,  221 => 59,  208 => 58,  194 => 54,  191 => 53,  184 => 50,  175 => 46,  168 => 42,  161 => 38,  154 => 34,  150 => 32,  148 => 31,  145 => 30,  139 => 28,  134 => 27,  131 => 26,  128 => 25,  115 => 24,  84 => 4,  71 => 3,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27@WebProfiler/Profiler/layout.html.twig\x27 %}

{% block stylesheets %}
    {{ parent() }}

    <style>
        .sf-profiler-kms .kms-detail {
            display: block;
            font-size: 12px;
        }
        .sf-profiler-kms .kms-ops .badge {
            margin-right: 4px;
            white-space: nowrap;
        }
        .sf-profiler-kms .kms-keys {
            font-size: 12px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
    </style>
{% endblock %}

{% block toolbar %}
    {% if collector.operationCount %}
        {% set icon %}
            {{ source(\x27@WebProfiler/Icon/key-management.svg\x27) }}
            <span class=\"sf-toolbar-value\">{{ collector.kmsCallCount }}</span>
        {% endset %}

        {% set text %}
            <div class=\"sf-toolbar-info-piece\">
                <b>KMS round trips</b>
                <span class=\"sf-toolbar-status\">{{ collector.kmsCallCount }}</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Operations</b>
                <span class=\"sf-toolbar-status\">{{ collector.operationCount }}</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Keys and scopes</b>
                <span class=\"sf-toolbar-status\">{{ collector.keys|length }}</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Errors</b>
                <span class=\"sf-toolbar-status {{ collector.errorCount ? \x27sf-toolbar-status-red\x27 }}\">{{ collector.errorCount }}</span>
            </div>
            <div class=\"sf-toolbar-info-piece\">
                <b>Total time</b>
                <span>{{ \x27%.2f\x27|format(collector.totalTime * 1000) }} <span class=\"unit\">ms</span></span>
            </div>
        {% endset %}

        {{ include(\x27@WebProfiler/Profiler/toolbar_item.html.twig\x27, {link: profiler_url, status: collector.errorCount ? \x27red\x27 : \x27\x27}) }}
    {% endif %}
{% endblock %}

{% block menu %}
    <span class=\"label {{ collector.operationCount == 0 ? \x27disabled\x27 }}\">
        <span class=\"icon\" aria-hidden=\"true\">{{ source(\x27@WebProfiler/Icon/key-management.svg\x27) }}</span>
        <strong>Key Management</strong>
        {% if collector.operationCount %}
            <span class=\"count\">
                <span>{{ collector.operationCount }}</span>
            </span>
        {% endif %}
    </span>
{% endblock %}

{% block panel %}
    <h2>Key Management</h2>

    {% if collector.operationCount == 0 %}
        <div class=\"empty empty-panel\">
            <p>Nothing was encrypted or decrypted.</p>
        </div>

        {{ _self.render_clients(collector) }}
    {% else %}
        <div class=\"metrics\">
            <div class=\"metric\">
                <span class=\"value\">{{ collector.kmsCallCount }}</span>
                <span class=\"label\">KMS round trips</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ collector.operationCount }}</span>
                <span class=\"label\">Operations</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ collector.keys|length }}</span>
                <span class=\"label\">Keys and scopes</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ collector.errorCount }}</span>
                <span class=\"label\">Errors</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ \x27%.2f\x27|format(collector.totalTime * 1000) }} <span class=\"unit\">ms</span></span>
                <span class=\"label\">Total time</span>
            </div>
            <div class=\"metric\">
                <span class=\"value\">{{ \x27%.2f\x27|format(collector.kmsTime * 1000) }} <span class=\"unit\">ms</span></span>
                <span class=\"label\">Spent in a KMS</span>
            </div>
        </div>

        <div class=\"sf-tabs sf-profiler-kms\">
            <div class=\"tab\">
                <h3 class=\"tab-title\">By caller <span class=\"badge\">{{ collector.callers|length }}</span></h3>

                <div class=\"tab-content\">
                    <p class=\"text-muted\">What each piece of code asked for, whatever the number of values it went through.</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Caller</th>
                                <th>Operations</th>
                                <th>KMS</th>
                                <th>Keys and scopes</th>
                                <th>Bytes</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            {% for caller in collector.callers %}
                                <tr>
                                    <td>
                                        {{ _self.render_caller(caller) }}
                                        {{ _self.render_error(caller) }}
                                    </td>
                                    <td class=\"kms-ops\">{{ _self.render_operations(caller) }}</td>
                                    <td class=\"nowrap {{ caller.layers.kms ? \x27\x27 : \x27text-muted\x27 }}\">{{ caller.layers.kms }}</td>
                                    <td>
                                        <ul class=\"kms-keys\">
                                            {% for key in caller.keys|slice(0, 6) %}
                                                <li><code>{{ key }}</code></li>
                                            {% endfor %}
                                            {% if caller.keys|length > 6 %}
                                                <li class=\"text-muted\">and {{ caller.keys|length - 6 }} more</li>
                                            {% endif %}
                                        </ul>
                                    </td>
                                    <td class=\"nowrap\">{{ _self.render_bytes(caller.in) }} &rarr; {{ _self.render_bytes(caller.out) }}</td>
                                    <td class=\"nowrap\">{{ _self.render_time(caller) }}</td>
                                </tr>
                            {% endfor %}
                        </tbody>
                    </table>
                </div>
            </div>

            <div class=\"tab\">
                <h3 class=\"tab-title\">By key <span class=\"badge\">{{ collector.keys|length }}</span></h3>

                <div class=\"tab-content\">
                    <p class=\"text-muted\">What each master key, scope and data key was used for. A scope reusing one data key over many payloads is a store doing its job.</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Operations</th>
                                <th>KMS</th>
                                <th>Data keys</th>
                                <th>Bytes</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            {% for key in collector.keys %}
                                <tr>
                                    <td>
                                        <code>{{ key.label }}</code>
                                        <span class=\"kms-detail text-muted\">
                                            {{ key.kind|replace({_: \x27 \x27}) }}
                                            {%- for backend in key.backends %} &bull; {{ backend|split(\x27\\\\\x27)|last }}{% endfor %}
                                        </span>
                                        {{ _self.render_error(key) }}
                                    </td>
                                    <td class=\"kms-ops\">
                                        {{ _self.render_operations(key) }}
                                        {% if key.aad %}
                                            <span class=\"kms-detail text-muted\">{{ key.aad }} with an AAD</span>
                                        {% endif %}
                                    </td>
                                    <td class=\"nowrap {{ key.layers.kms ? \x27\x27 : \x27text-muted\x27 }}\">
                                        {{ key.layers.kms }}
                                        <span class=\"kms-detail text-muted\">{{ key.origins.bridge ? \x27bridge\x27 : \x27core\x27 }}</span>
                                    </td>
                                    <td>
                                        {% if key.data_keys is empty %}
                                            <span class=\"text-muted\">&ndash;</span>
                                        {% else %}
                                            <ul class=\"kms-keys\">
                                                {% for reference in key.data_keys %}
                                                    <li><code>{{ reference }}</code></li>
                                                {% endfor %}
                                            </ul>
                                        {% endif %}
                                    </td>
                                    <td class=\"nowrap\">{{ _self.render_bytes(key.in) }} &rarr; {{ _self.render_bytes(key.out) }}</td>
                                    <td class=\"nowrap\">{{ _self.render_time(key) }}</td>
                                </tr>
                            {% endfor %}
                        </tbody>
                    </table>
                </div>
            </div>

            <div class=\"tab\">
                <h3 class=\"tab-title\">Services <span class=\"badge\">{{ collector.services|reduce((total, services) => total + services|length, 0) }}</span></h3>

                <div class=\"tab-content\">
                    <p class=\"text-muted\">Which configured service did the work. The origin is read from the backend class: a bridge reaches a provider, core is one of the backends the component ships, which may still load its key material from elsewhere.</p>

                    <table>
                        <thead>
                            <tr>
                                <th>Layer</th>
                                <th>Service</th>
                                <th>Class</th>
                                <th>Origin</th>
                                <th>Operations</th>
                                <th>Time</th>
                                <th>Errors</th>
                            </tr>
                        </thead>
                        <tbody>
                            {% for layer, services in collector.services %}
                                {% for name, service in services %}
                                    <tr>
                                        <td class=\"nowrap\">{{ layer }}</td>
                                        <td class=\"nowrap\">{{ name }}</td>
                                        <td><code>{{ service.backend|default(\x27(unknown)\x27) }}</code></td>
                                        <td class=\"nowrap\">{{ service.origins.bridge ? \x27bridge\x27 : \x27core\x27 }}</td>
                                        <td class=\"nowrap\">{{ service.ops }}</td>
                                        <td class=\"nowrap\">{{ _self.render_time(service) }}</td>
                                        <td class=\"nowrap {{ service.errors ? \x27text-danger\x27 }}\">{{ service.errors }}</td>
                                    </tr>
                                {% endfor %}
                            {% endfor %}
                        </tbody>
                    </table>

                    {{ _self.render_clients(collector) }}
                </div>
            </div>
        </div>
    {% endif %}
{% endblock %}

{% macro render_time(group) %}
    {%- set average = group.time * 1000 / group.ops -%}
    {{ \x27%.2f\x27|format(group.time * 1000) }} ms
    <span class=\"kms-detail text-muted\">
        {%- if average < 0.01 -%}
            {{ \x27%.0f\x27|format(average * 1000) }} &micro;s / operation
        {%- else -%}
            {{ \x27%.2f\x27|format(average) }} ms / operation
        {%- endif -%}
    </span>
{% endmacro %}

{% macro render_operations(group) %}
    {%- for operation, count in group.operations -%}
        <span class=\"badge\">{{ count }} {{ operation|replace({_: \x27 \x27}) }}</span>
    {%- endfor -%}
{% endmacro %}

{% macro render_error(group) %}
    {%- if group.error -%}
        <span class=\"kms-detail text-danger\">
            {{- group.errors }} &times; {{ group.error.class|split(\x27\\\\\x27)|last }}: {{ group.error.message -}}
        </span>
    {%- endif -%}
{% endmacro %}

{% macro render_clients(collector) %}
    {% if collector.clients %}
        <h3>Configured clients</h3>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                {% for name in collector.clients %}
                    <tr>
                        <td class=\"nowrap\">{{ name }}</td>
                        <td class=\"nowrap\">{{ collector.services.kms[name].ops|default(0) }}</td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>
    {% endif %}
{% endmacro %}

{% macro render_bytes(bytes) %}
    {%- if bytes is null or bytes == 0 -%}
        <span class=\"text-muted\">&ndash;</span>
    {%- elseif bytes < 1024 -%}
        {{- bytes }} B
    {%- else -%}
        {{- (bytes / 1024)|number_format(1) }} KiB
    {%- endif -%}
{% endmacro %}

{% macro render_caller(caller) %}
    {%- if caller.file is null -%}
        <span class=\"text-muted\">unknown</span>
    {%- else -%}
        {%- set link = caller.file|file_link(caller.line) -%}
        {%- if link -%}
            <a href=\"{{ link }}\" title=\"{{ caller.file }}\">{{ caller.name }}</a>
        {%- else -%}
            <abbr title=\"{{ caller.file }}\">{{ caller.name }}</abbr>
        {%- endif -%}
        <span class=\"kms-detail text-muted\">line {{ caller.line }}</span>
    {%- endif -%}
{% endmacro %}
", "@WebProfiler/Collector/key_management.html.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\symfony\\web-profiler-bundle\\Resources\\views\\Collector\\key_management.html.twig");
    }
}
