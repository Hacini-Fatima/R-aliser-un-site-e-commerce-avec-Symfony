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

/* namespace.twig */
class __TwigTemplate_4560120112736a10764e6769200e11fb extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private int $activeRenders = 0;
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body_class' => [$this, 'block_body_class'],
            'page_id' => [$this, 'block_page_id'],
            'below_menu' => [$this, 'block_below_menu'],
            'page_content' => [$this, 'block_page_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("layout/layout.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        ++$this->activeRenders;
        try {
            // line 2
            $macros["_v0"] = $this->macros["_v0"] = $this->load("macros.twig", 2)->unwrap()->getMacroNamespace();
            // line 1
            $this->parent = $this->load("layout/layout.twig", 1);
            yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        } finally {
            if (!--$this->activeRenders) {
                $this->macros = [];
            }
        }
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield (string) ((((isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 3, $this->source); })()) == "")) ? ($this->escaper->escape(Doctum\Tree::getGlobalNamespaceName(), "html", null, true)) : ((isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 3, $this->source); })())));
        yield " | ";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        return; yield;
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body_class(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "namespace";
        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_id(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield (string) $this->escaper->escape(("namespace:" . Twig\Extension\CoreExtension::replace(((((isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 5, $this->source); })()) == "")) ? (Doctum\Tree::getGlobalNamespacePageName()) : ((isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 5, $this->source); })()))), ["\\" => "_"])), "html", null, true);
        return; yield;
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_below_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield "    <div class=\"namespace-breadcrumbs\">
        <ol class=\"breadcrumb\">
            <li><span class=\"label label-default\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Namespace");
        // line 10
        yield "</span></li>
            ";
        // line 11
        yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("breadcrumbs", [(isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 11, $this->source); })())], $context, 11, $this->source);
        yield "
        </ol>
    </div>
";
        return; yield;
    }

    // line 16
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 17
        yield "
    <div class=\"page-header\">
        <h1>";
        // line 19
        yield (string) ((((isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 19, $this->source); })()) == "")) ? ($this->escaper->escape(Doctum\Tree::getGlobalNamespaceName(), "html", null, true)) : ((isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 19, $this->source); })())));
        yield "</h1>
    </div>

    ";
        // line 22
        if ((($tmp = (isset($context["subnamespaces"]) || array_key_exists("subnamespaces", $context) ? $context["subnamespaces"] : (function () { throw new RuntimeError('Variable "subnamespaces" does not exist.', 22, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 23
            yield "        <h2>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Namespaces");
            yield "</h2>
        <div class=\"namespace-list\">
            ";
            // line 25
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["subnamespaces"]) || array_key_exists("subnamespaces", $context) ? $context["subnamespaces"] : (function () { throw new RuntimeError('Variable "subnamespaces" does not exist.', 25, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["ns"]) {
                yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("namespace_link", [$context["ns"]], $context, 25, $this->source);
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['ns'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 26
            yield "        </div>
    ";
        }
        // line 28
        yield "
    ";
        // line 29
        if ((($tmp = (isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 29, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 30
            yield "        <h2>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Classes");
            yield "</h2>";
            // line 31
            yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("render_classes", [(isset($context["classes"]) || array_key_exists("classes", $context) ? $context["classes"] : (function () { throw new RuntimeError('Variable "classes" does not exist.', 31, $this->source); })())], $context, 31, $this->source);
        }
        // line 33
        yield "
    ";
        // line 34
        if ((($tmp = (isset($context["interfaces"]) || array_key_exists("interfaces", $context) ? $context["interfaces"] : (function () { throw new RuntimeError('Variable "interfaces" does not exist.', 34, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "        <h2>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Interfaces");
            yield "</h2>";
            // line 36
            yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("render_classes", [(isset($context["interfaces"]) || array_key_exists("interfaces", $context) ? $context["interfaces"] : (function () { throw new RuntimeError('Variable "interfaces" does not exist.', 36, $this->source); })())], $context, 36, $this->source);
        }
        // line 38
        yield "
    ";
        // line 39
        if ((($tmp = (isset($context["functions"]) || array_key_exists("functions", $context) ? $context["functions"] : (function () { throw new RuntimeError('Variable "functions" does not exist.', 39, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 40
            yield "        <h2>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Functions");
            yield "</h2>

        <div class=\"container-fluid underlined\">
            ";
            // line 43
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["functions"]) || array_key_exists("functions", $context) ? $context["functions"] : (function () { throw new RuntimeError('Variable "functions" does not exist.', 43, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["function"]) {
                // line 44
                yield "                <div class=\"row\" id=\"function_";
                yield (string) CoreExtension::getAttribute($this->env, $this->source, $context["function"], "name", [], "any", false, false, false, 44);
                yield "\">
                    <div class=\"col-md-2 type\">
                        ";
                // line 46
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "isStatic", [], "method", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "static";
                }
                // line 47
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "isProtected", [], "method", false, false, false, 47)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "protected";
                }
                // line 48
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "isPrivate", [], "method", false, false, false, 48)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "private";
                }
                // line 49
                yield "                        ";
                yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("hint_link", [CoreExtension::getAttribute($this->env, $this->source, $context["function"], "hint", [], "any", false, false, false, 49)], $context, 49, $this->source);
                yield "
                    </div>
                    <div class=\"col-md-8\">
                        ";
                // line 52
                yield (string) CoreExtension::getAttribute($this->env, $this->source, $context["function"], "name", [], "any", false, false, false, 52);
                // line 53
                yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("function_parameters_signature", [$context["function"]], $context, 53, $this->source);
                // line 54
                yield "<br>
                        ";
                // line 55
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "isInternal", [], "method", false, false, false, 55)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<span class=\"label label-warning\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("internal");
                    yield "</span>";
                }
                // line 56
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "isDeprecated", [], "method", false, false, false, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "<span class=\"label label-danger\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("deprecated");
                    yield "</span>";
                }
                // line 57
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "hasSince", [], "method", false, false, false, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 58
                    yield "                            <i>";
                    yield (string) $this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Since:"), "html", null, true);
                    yield " ";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["function"], "getSince", [], "method", false, false, false, 58), "html", null, true);
                    yield "</i>
                            <br>
                        ";
                }
                // line 61
                yield "                        ";
                if ( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["function"], "shortdesc", [], "any", false, false, false, 61)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 62
                    yield "                            <p class=\"no-description\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("No description");
                    yield "</p>
                        ";
                } else {
                    // line 64
                    yield "                            <p>";
                    yield (string) $this->extensions['Doctum\Renderer\TwigExtension']->markdownToHtml($this->extensions['Doctum\Renderer\TwigExtension']->parseDesc(CoreExtension::getAttribute($this->env, $this->source, $context["function"], "shortdesc", [], "any", false, false, false, 64), $context["function"]));
                    yield "</p>";
                }
                // line 66
                yield "                    </div>
                    <div class=\"col-md-2\">
                        <div class=\"location\">";
                // line 69
                if ( !(CoreExtension::getAttribute($this->env, $this->source, $context["function"], "namespace", [], "any", false, false, false, 69) === (isset($context["namespace"]) || array_key_exists("namespace", $context) ? $context["namespace"] : (function () { throw new RuntimeError('Variable "namespace" does not exist.', 69, $this->source); })()))) {
                    // line 70
                    yield "<em><a href=\"";
                    yield (string) $this->extensions['Doctum\Renderer\TwigExtension']->pathForFunction($context, $context["function"]);
                    yield "\">";
                    yield (string) $context["function"];
                    yield "</a></em>";
                }
                // line 71
                yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("method_source_link", [$context["function"]], $context, 71, $this->source);
                yield "
                        </div>
                    </div>
                </div>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['function'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 76
            yield "        </div>
    ";
        }
        // line 78
        yield "
    ";
        // line 79
        if ((($tmp = (isset($context["exceptions"]) || array_key_exists("exceptions", $context) ? $context["exceptions"] : (function () { throw new RuntimeError('Variable "exceptions" does not exist.', 79, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 80
            yield "        <h2>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Exceptions");
            yield "</h2>";
            // line 81
            yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("render_classes", [(isset($context["exceptions"]) || array_key_exists("exceptions", $context) ? $context["exceptions"] : (function () { throw new RuntimeError('Variable "exceptions" does not exist.', 81, $this->source); })())], $context, 81, $this->source);
        }
        // line 83
        yield "
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "namespace.twig";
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
        return array (  323 => 83,  320 => 81,  316 => 80,  314 => 79,  311 => 78,  307 => 76,  295 => 71,  288 => 70,  286 => 69,  282 => 66,  277 => 64,  271 => 62,  268 => 61,  259 => 58,  256 => 57,  249 => 56,  243 => 55,  240 => 54,  238 => 53,  236 => 52,  229 => 49,  224 => 48,  219 => 47,  215 => 46,  209 => 44,  205 => 43,  198 => 40,  196 => 39,  193 => 38,  190 => 36,  186 => 35,  184 => 34,  181 => 33,  178 => 31,  174 => 30,  172 => 29,  169 => 28,  165 => 26,  155 => 25,  149 => 23,  147 => 22,  141 => 19,  137 => 17,  130 => 16,  121 => 11,  118 => 10,  113 => 8,  106 => 7,  95 => 5,  84 => 4,  71 => 3,  61 => 1,  59 => 2,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"layout/layout.twig\" %}
{% from \"macros.twig\" import breadcrumbs, render_classes, class_link, namespace_link, hint_link, deprecated, function_parameters_signature, method_source_link %}
{% block title %}{{ namespace == \x27\x27 ? global_namespace_name() : namespace|raw }} | {{ parent() }}{% endblock %}
{% block body_class \x27namespace\x27 %}
{% block page_id \x27namespace:\x27 ~ ((namespace == \x27\x27 ? global_namespace_page_name() : namespace)|replace({\x27\\\\\x27: \x27_\x27})) %}

{% block below_menu %}
    <div class=\"namespace-breadcrumbs\">
        <ol class=\"breadcrumb\">
            <li><span class=\"label label-default\">{% trans \x27Namespace\x27 %}</span></li>
            {{ breadcrumbs(namespace) }}
        </ol>
    </div>
{% endblock %}

{% block page_content %}

    <div class=\"page-header\">
        <h1>{{ namespace == \x27\x27 ? global_namespace_name() : namespace|raw }}</h1>
    </div>

    {% if subnamespaces %}
        <h2>{% trans \x27Namespaces\x27 %}</h2>
        <div class=\"namespace-list\">
            {% for ns in subnamespaces %}{{ namespace_link(ns) }}{% endfor %}
        </div>
    {% endif %}

    {% if classes %}
        <h2>{% trans \x27Classes\x27 %}</h2>
        {{- render_classes(classes) -}}
    {% endif %}

    {% if interfaces %}
        <h2>{% trans \x27Interfaces\x27 %}</h2>
        {{- render_classes(interfaces) -}}
    {% endif %}

    {% if functions %}
        <h2>{% trans \x27Functions\x27 %}</h2>

        <div class=\"container-fluid underlined\">
            {% for function in functions %}
                <div class=\"row\" id=\"function_{{ function.name|raw }}\">
                    <div class=\"col-md-2 type\">
                        {% if function.isStatic() %}static{% endif %}
                        {% if function.isProtected() %}protected{% endif %}
                        {% if function.isPrivate() %}private{% endif %}
                        {{ hint_link(function.hint) }}
                    </div>
                    <div class=\"col-md-8\">
                        {{ function.name|raw }}
                        {{- function_parameters_signature(function) -}}
                        <br>
                        {% if function.isInternal() %}<span class=\"label label-warning\">{% trans \x27internal\x27 %}</span>{% endif %}
                        {% if function.isDeprecated() %}<span class=\"label label-danger\">{% trans \x27deprecated\x27 %}</span>{% endif %}
                        {% if function.hasSince() %}
                            <i>{{ \x27Since:\x27|trans }} {{ function.getSince() }}</i>
                            <br>
                        {% endif %}
                        {% if not function.shortdesc %}
                            <p class=\"no-description\">{% trans \x27No description\x27 %}</p>
                        {% else %}
                            <p>{{ function.shortdesc|desc(function)|md_to_html }}</p>
                        {%- endif %}
                    </div>
                    <div class=\"col-md-2\">
                        <div class=\"location\">
                        {%- if function.namespace is not same as(namespace) -%}
                            <em><a href=\"{{ function_path(function) }}\">{{ function|raw }}</a></em>
                        {%- endif -%}{{ method_source_link(function) }}
                        </div>
                    </div>
                </div>
            {% endfor %}
        </div>
    {% endif %}

    {% if exceptions %}
        <h2>{% trans \x27Exceptions\x27 %}</h2>
        {{- render_classes(exceptions) -}}
    {% endif %}

{% endblock %}
", "namespace.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\namespace.twig");
    }
}
