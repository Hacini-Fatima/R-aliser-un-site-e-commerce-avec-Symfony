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

/* doc-index.twig */
class __TwigTemplate_bf50940f9e0558586d0d8414ea8d35c3 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private int $activeRenders = 0;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body_class' => [$this, 'block_body_class'],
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
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Index");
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
        yield "doc-index";
        return; yield;
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 7
        yield "
    <div class=\"page-header\">
        <h1>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Index");
        // line 9
        yield "</h1>
    </div>

    <ul class=\"pagination\">
        ";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(range("A", "Z"));
        foreach ($context['_seq'] as $context["_key"] => $context["letter"]) {
            // line 14
            yield "            ";
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["items"] ?? null), $context["letter"], [], "array", true, true, false, 14) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 14, $this->source); })()), $context["letter"], [], "array", false, false, false, 14)) > 1))) {
                // line 15
                yield "                <li><a href=\"#letter";
                yield (string) $context["letter"];
                yield "\">";
                yield (string) $context["letter"];
                yield "</a></li>
            ";
            } else {
                // line 17
                yield "                <li class=\"disabled\"><a href=\"#letter";
                yield (string) $context["letter"];
                yield "\">";
                yield (string) $context["letter"];
                yield "</a></li>
            ";
            }
            // line 19
            yield "        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['letter'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 20
        yield "    </ul>

    ";
        // line 22
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 22, $this->source); })()));
        foreach ($context['_seq'] as $context["letter"] => $context["elements"]) {
            // line 23
            yield "<h2 id=\"letter";
            yield (string) $context["letter"];
            yield "\">";
            yield (string) $context["letter"];
            yield "</h2>
        <dl id=\"index";
            // line 24
            yield (string) $context["letter"];
            yield "\">";
            // line 25
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["elements"]);
            foreach ($context['_seq'] as $context["_key"] => $context["element"]) {
                // line 26
                $context["type"] = CoreExtension::getAttribute($this->env, $this->source, $context["element"], 0, [], "array", false, false, false, 26);
                // line 27
                $context["value"] = CoreExtension::getAttribute($this->env, $this->source, $context["element"], 1, [], "array", false, false, false, 27);
                // line 28
                if (("class" == (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 28, $this->source); })()))) {
                    // line 29
                    yield "<dt>";
                    yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("class_link", [(isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 29, $this->source); })())], $context, 29, $this->source);
                    if ((($tmp = (isset($context["has_namespaces"]) || array_key_exists("has_namespaces", $context) ? $context["has_namespaces"] : (function () { throw new RuntimeError('Variable "has_namespaces" does not exist.', 29, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield " &mdash; <em>";
                        yield (string) Twig\Extension\CoreExtension::sprintf(\Wdes\phpI18nL10n\Launcher::gettext("Class in namespace %s"), ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("namespace_link", [CoreExtension::getAttribute($this->env, $this->source,                         // line 30
(isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 30, $this->source); })()), "namespace", [], "any", false, false, false, 30)], $context, 30, $this->source));
                    }
                    // line 31
                    yield "</em></dt>
                    <dd>";
                    // line 32
                    yield (string) $this->extensions['Doctum\Renderer\TwigExtension']->markdownToHtml($this->extensions['Doctum\Renderer\TwigExtension']->parseDesc(CoreExtension::getAttribute($this->env, $this->source, (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 32, $this->source); })()), "shortdesc", [], "any", false, false, false, 32), (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 32, $this->source); })())));
                    yield "</dd>";
                } elseif (("method" ==                 // line 33
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 33, $this->source); })()))) {
                    // line 34
                    yield "<dt>";
                    yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("method_link", [(isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 34, $this->source); })())], $context, 34, $this->source);
                    yield "() &mdash; <em>";
                    yield (string) Twig\Extension\CoreExtension::sprintf(\Wdes\phpI18nL10n\Launcher::gettext("Method in class %s"), ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("class_link", [CoreExtension::getAttribute($this->env, $this->source,                     // line 35
(isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 35, $this->source); })()), "class", [], "any", false, false, false, 35)], $context, 35, $this->source));
                    // line 36
                    yield "</em></dt>
                    <dd>";
                    // line 37
                    yield (string) $this->extensions['Doctum\Renderer\TwigExtension']->markdownToHtml($this->extensions['Doctum\Renderer\TwigExtension']->parseDesc(CoreExtension::getAttribute($this->env, $this->source, (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 37, $this->source); })()), "shortdesc", [], "any", false, false, false, 37), CoreExtension::getAttribute($this->env, $this->source, (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 37, $this->source); })()), "class", [], "any", false, false, false, 37)));
                    yield "</dd>";
                } elseif (("property" ==                 // line 38
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 38, $this->source); })()))) {
                    // line 39
                    yield "<dt>\$";
                    yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("property_link", [(isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 39, $this->source); })())], $context, 39, $this->source);
                    yield " &mdash; <em>";
                    yield (string) Twig\Extension\CoreExtension::sprintf(\Wdes\phpI18nL10n\Launcher::gettext("Property in class %s"), ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("class_link", [CoreExtension::getAttribute($this->env, $this->source,                     // line 40
(isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 40, $this->source); })()), "class", [], "any", false, false, false, 40)], $context, 40, $this->source));
                    // line 41
                    yield "</em></dt>
                    <dd>";
                    // line 42
                    yield (string) $this->extensions['Doctum\Renderer\TwigExtension']->markdownToHtml($this->extensions['Doctum\Renderer\TwigExtension']->parseDesc(CoreExtension::getAttribute($this->env, $this->source, (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 42, $this->source); })()), "shortdesc", [], "any", false, false, false, 42), CoreExtension::getAttribute($this->env, $this->source, (isset($context["value"]) || array_key_exists("value", $context) ? $context["value"] : (function () { throw new RuntimeError('Variable "value" does not exist.', 42, $this->source); })()), "class", [], "any", false, false, false, 42)));
                    yield "</dd>";
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['element'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 45
            yield "        </dl>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['letter'], $context['elements'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "doc-index.twig";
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
        return array (  214 => 45,  205 => 42,  202 => 41,  200 => 40,  196 => 39,  194 => 38,  191 => 37,  188 => 36,  186 => 35,  182 => 34,  180 => 33,  177 => 32,  174 => 31,  171 => 30,  166 => 29,  164 => 28,  162 => 27,  160 => 26,  156 => 25,  153 => 24,  146 => 23,  142 => 22,  138 => 20,  131 => 19,  123 => 17,  115 => 15,  112 => 14,  108 => 13,  102 => 9,  97 => 7,  90 => 6,  79 => 4,  66 => 3,  56 => 1,  54 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"layout/layout.twig\" %}
{% from \"macros.twig\" import class_link, namespace_link, method_link, property_link %}
{% block title %}{% trans \x27Index\x27 %} | {{ parent() }}{% endblock %}
{% block body_class \x27doc-index\x27 %}

{% block page_content %}

    <div class=\"page-header\">
        <h1>{% trans \x27Index\x27 %}</h1>
    </div>

    <ul class=\"pagination\">
        {% for letter in \x27A\x27..\x27Z\x27 %}
            {% if items[letter] is defined and items[letter]|length > 1 %}
                <li><a href=\"#letter{{ letter|raw }}\">{{ letter|raw }}</a></li>
            {% else %}
                <li class=\"disabled\"><a href=\"#letter{{ letter|raw }}\">{{ letter|raw }}</a></li>
            {% endif %}
        {% endfor %}
    </ul>

    {% for letter, elements in items -%}
        <h2 id=\"letter{{ letter|raw }}\">{{ letter|raw }}</h2>
        <dl id=\"index{{ letter|raw }}\">
            {%- for element in elements %}
                {%- set type = element[0] %}
                {%- set value = element[1] %}
                {%- if \x27class\x27 == type -%}
                    <dt>{{ class_link(value) }}{% if has_namespaces %} &mdash; <em>{{\x27Class in namespace %s\x27|trans|format(
                        namespace_link(value.namespace)
                    )|raw}}{% endif %}</em></dt>
                    <dd>{{ value.shortdesc|desc(value)|md_to_html }}</dd>
                {%- elseif \x27method\x27 == type -%}
                    <dt>{{ method_link(value) }}() &mdash; <em>{{ \x27Method in class %s\x27|trans|format(
                        class_link(value.class)
                    )|raw }}</em></dt>
                    <dd>{{ value.shortdesc|desc(value.class)|md_to_html }}</dd>
                {%- elseif \x27property\x27 == type -%}
                    <dt>\${{ property_link(value) }} &mdash; <em>{{ \x27Property in class %s\x27|trans|format(
                        class_link(value.class)
                    )|raw}}</em></dt>
                    <dd>{{ value.shortdesc|desc(value.class)|md_to_html }}</dd>
                {%- endif %}
            {%- endfor %}
        </dl>
    {%- endfor %}
{% endblock %}
", "doc-index.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\doc-index.twig");
    }
}
