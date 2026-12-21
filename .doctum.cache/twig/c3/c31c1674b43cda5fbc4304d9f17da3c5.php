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

/* layout/layout.twig */
class __TwigTemplate_117202cf09b212ee3192ea9094692164 extends Template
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
            'content' => [$this, 'block_content'],
            'below_menu' => [$this, 'block_below_menu'],
            'page_content' => [$this, 'block_page_content'],
            'menu' => [$this, 'block_menu'],
            'leftnav' => [$this, 'block_leftnav'],
            'control_panel' => [$this, 'block_control_panel'],
            'footer' => [$this, 'block_footer'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("layout/base.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layout/base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "    <div id=\"content\">
        <div id=\"left-column\">
            ";
        // line 6
        yield from         $this->unwrap()->yieldBlock("control_panel", $context, $blocks);
        yield "
            ";
        // line 7
        yield from         $this->unwrap()->yieldBlock("leftnav", $context, $blocks);
        yield "
        </div>
        <div id=\"right-column\">
            ";
        // line 10
        yield from         $this->unwrap()->yieldBlock("menu", $context, $blocks);
        yield "
            ";
        // line 11
        yield from $this->unwrap()->yieldBlock('below_menu', $context, $blocks);
        // line 12
        yield "            <div id=\"page-content\">";
        // line 13
        yield from $this->unwrap()->yieldBlock('page_content', $context, $blocks);
        // line 14
        yield "</div>";
        // line 15
        yield from         $this->unwrap()->yieldBlock("footer", $context, $blocks);
        // line 16
        yield "</div>
    </div>
";
        return; yield;
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_below_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "";
        return; yield;
    }

    // line 13
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "";
        return; yield;
    }

    // line 20
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 21
        yield "    <nav id=\"site-nav\" class=\"navbar navbar-default\" role=\"navigation\">
        <div class=\"container-fluid\">
            <div class=\"navbar-header\">
                <button type=\"button\" class=\"navbar-toggle\" data-toggle=\"collapse\" data-target=\"#navbar-elements\">
                    <span class=\"sr-only\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Toggle navigation");
        // line 25
        yield "</span>
                    <span class=\"icon-bar\"></span>
                    <span class=\"icon-bar\"></span>
                    <span class=\"icon-bar\"></span>
                </button>
                <a class=\"navbar-brand\" href=\"";
        // line 30
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "index.html"), "html", null, true);
        yield "\">";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 30, $this->source); })()), "config", ["title"], "method", false, false, false, 30), "html", null, true);
        yield "</a>
            </div>
            <div class=\"collapse navbar-collapse\" id=\"navbar-elements\">
                <ul class=\"nav navbar-nav\">
                    ";
        // line 34
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 34, $this->source); })()), "versions", [], "any", false, false, false, 34)) > 1)) {
            // line 35
            yield "                    <li role=\"presentation\" class=\"dropdown visible-xs-block visible-sm-block\">
                        <a class=\"dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\"
                            role=\"button\" aria-haspopup=\"true\" aria-expanded=\"false\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Versions");
            // line 38
            yield "&nbsp;<span class=\"caret\"></span>
                        </a>
                        <ul class=\"dropdown-menu\">
                        ";
            // line 41
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 41, $this->source); })()), "versions", [], "any", false, false, false, 41));
            foreach ($context['_seq'] as $context["_key"] => $context["version"]) {
                // line 42
                yield "<li ";
                yield (string) ((($context["version"] == CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 42, $this->source); })()), "version", [], "any", false, false, false, 42))) ? ("class=\"active\"") : (""));
                yield "><a href=\"";
                yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, (("../" . Twig\Extension\CoreExtension::urlencode($context["version"])) . "/index.html")), "html", null, true);
                yield "\" data-version=\"";
                yield (string) $this->escaper->escape($context["version"], "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "longname", [], "any", false, false, false, 42), "html", null, true);
                yield "</a></li>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['version'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 44
            yield "</ul>
                    </li>
                    ";
        }
        // line 47
        yield "<li><a href=\"";
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "classes.html"), "html", null, true);
        yield "\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Classes");
        yield "</a></li>
                    ";
        // line 48
        if ((($tmp = (isset($context["has_namespaces"]) || array_key_exists("has_namespaces", $context) ? $context["has_namespaces"] : (function () { throw new RuntimeError('Variable "has_namespaces" does not exist.', 48, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 49
            yield "<li><a href=\"";
            yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "namespaces.html"), "html", null, true);
            yield "\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Namespaces");
            yield "</a></li>
                    ";
        }
        // line 51
        yield "<li><a href=\"";
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "interfaces.html"), "html", null, true);
        yield "\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Interfaces");
        yield "</a></li>
                    <li><a href=\"";
        // line 52
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "traits.html"), "html", null, true);
        yield "\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Traits");
        yield "</a></li>
                    <li><a href=\"";
        // line 53
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "doc-index.html"), "html", null, true);
        yield "\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Index");
        yield "</a></li>
                    <li><a href=\"";
        // line 54
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "search.html"), "html", null, true);
        yield "\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search");
        yield "</a></li>
                </ul>
            </div>
        </div>
    </nav>
";
        return; yield;
    }

    // line 61
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_leftnav(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 62
        yield "    <div id=\"api-tree\"></div>
";
        return; yield;
    }

    // line 65
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_control_panel(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 66
        yield "    <div id=\"control-panel\">
        ";
        // line 67
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 67, $this->source); })()), "versions", [], "any", false, false, false, 67)) > 1)) {
            // line 68
            yield "            <form action=\"#\">
                <select class=\"form-control\" id=\"version-switcher\" name=\"version\">
                    ";
            // line 70
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 70, $this->source); })()), "versions", [], "any", false, false, false, 70));
            foreach ($context['_seq'] as $context["_key"] => $context["version"]) {
                // line 71
                yield "                        <option
                            value=\"";
                // line 72
                yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, (("../" . Twig\Extension\CoreExtension::urlencode($context["version"])) . "/index.html")), "html", null, true);
                yield "\"
                            data-version=\"";
                // line 73
                yield (string) $this->escaper->escape($context["version"], "html", null, true);
                yield "\" ";
                yield (string) ((($context["version"] == CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 73, $this->source); })()), "version", [], "any", false, false, false, 73))) ? ("selected") : (""));
                yield ">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["version"], "longname", [], "any", false, false, false, 73), "html", null, true);
                yield "</option>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['version'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 75
            yield "                </select>
            </form>
        ";
        }
        // line 78
        yield "        <div class=\"search-bar hidden\" id=\"search-progress-bar-container\">
            <div class=\"progress\">
                <div class=\"progress-bar\" role=\"progressbar\" id=\"search-progress-bar\"
                    aria-valuenow=\"0\" aria-valuemin=\"0\" aria-valuemax=\"100\" style=\"width: 0%\"></div>
            </div>
        </div>
        <form id=\"search-form\" action=\"";
        // line 84
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "search.html"), "html", null, true);
        yield "\">
            <span class=\"icon icon-search\"></span>
            <input name=\"search\"
                   id=\"doctum-search-auto-complete\"
                   class=\"typeahead form-control\"
                   type=\"search\"
                   placeholder=\"";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search");
        // line 90
        yield "\"
                   spellcheck=\"false\"
                   autocorrect=\"off\"
                   autocomplete=\"off\"
                   autocapitalize=\"off\">
            <div class=\"auto-complete-results\" id=\"auto-complete-results\"></div>
        </form>
    </div>
";
        return; yield;
    }

    // line 100
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 101
        yield "<div id=\"footer\">
        ";
        // line 102
        yield (string) Twig\Extension\CoreExtension::sprintf(\Wdes\phpI18nL10n\Launcher::gettext("Generated by %sDoctum, a API Documentation generator and fork of Sami%s."), "<a href=\"https://github.com/code-lts/doctum\">", "</a>");
        // line 105
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 105, $this->source); })()), "hasFooterLink", [], "method", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 106
            $context["link"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 106, $this->source); })()), "getFooterLink", [], "method", false, false, false, 106);
            // line 107
            yield "            <br/>";
            // line 108
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 108, $this->source); })()), "before_text", [], "any", false, false, false, 108), "html", null, true);
            // line 109
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 109, $this->source); })()), "href", [], "any", false, false, false, 109))) {
                // line 110
                yield " ";
                yield "<a href=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 110, $this->source); })()), "href", [], "any", false, false, false, 110), "html", null, true);
                yield "\" rel=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 110, $this->source); })()), "rel", [], "any", false, false, false, 110), "html", null, true);
                yield "\" target=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 110, $this->source); })()), "target", [], "any", false, false, false, 110), "html", null, true);
                yield "\">";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 110, $this->source); })()), "link_text", [], "any", false, false, false, 110), "html", null, true);
                yield "</a>";
                yield " ";
            }
            // line 112
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["link"]) || array_key_exists("link", $context) ? $context["link"] : (function () { throw new RuntimeError('Variable "link" does not exist.', 112, $this->source); })()), "after_text", [], "any", false, false, false, 112), "html", null, true);
        }
        // line 114
        yield "</div>";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "layout/layout.twig";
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
        return array (  369 => 114,  366 => 112,  353 => 110,  351 => 109,  349 => 108,  347 => 107,  345 => 106,  343 => 105,  341 => 102,  338 => 101,  331 => 100,  318 => 90,  308 => 84,  300 => 78,  295 => 75,  282 => 73,  278 => 72,  275 => 71,  271 => 70,  267 => 68,  265 => 67,  262 => 66,  255 => 65,  249 => 62,  242 => 61,  229 => 54,  223 => 53,  217 => 52,  210 => 51,  202 => 49,  200 => 48,  193 => 47,  188 => 44,  172 => 42,  168 => 41,  163 => 38,  158 => 35,  156 => 34,  147 => 30,  140 => 25,  133 => 21,  126 => 20,  115 => 13,  104 => 11,  97 => 16,  95 => 15,  93 => 14,  91 => 13,  89 => 12,  87 => 11,  83 => 10,  77 => 7,  73 => 6,  69 => 4,  62 => 3,  51 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"layout/base.twig\" %}

{% block content %}
    <div id=\"content\">
        <div id=\"left-column\">
            {{ block(\x27control_panel\x27) }}
            {{ block(\x27leftnav\x27) }}
        </div>
        <div id=\"right-column\">
            {{ block(\x27menu\x27) }}
            {% block below_menu \x27\x27 %}
            <div id=\"page-content\">
                {%- block page_content \x27\x27 -%}
            </div>
            {{- block(\x27footer\x27) -}}
        </div>
    </div>
{% endblock %}

{% block menu %}
    <nav id=\"site-nav\" class=\"navbar navbar-default\" role=\"navigation\">
        <div class=\"container-fluid\">
            <div class=\"navbar-header\">
                <button type=\"button\" class=\"navbar-toggle\" data-toggle=\"collapse\" data-target=\"#navbar-elements\">
                    <span class=\"sr-only\">{% trans \x27Toggle navigation\x27 %}</span>
                    <span class=\"icon-bar\"></span>
                    <span class=\"icon-bar\"></span>
                    <span class=\"icon-bar\"></span>
                </button>
                <a class=\"navbar-brand\" href=\"{{ path(\x27index.html\x27) }}\">{{ project.config(\x27title\x27) }}</a>
            </div>
            <div class=\"collapse navbar-collapse\" id=\"navbar-elements\">
                <ul class=\"nav navbar-nav\">
                    {% if project.versions|length > 1 %}
                    <li role=\"presentation\" class=\"dropdown visible-xs-block visible-sm-block\">
                        <a class=\"dropdown-toggle\" data-toggle=\"dropdown\" href=\"#\"
                            role=\"button\" aria-haspopup=\"true\" aria-expanded=\"false\">
                        {%- trans \x27Versions\x27 %}&nbsp;<span class=\"caret\"></span>
                        </a>
                        <ul class=\"dropdown-menu\">
                        {% for version in project.versions -%}
                            <li {{ version == project.version ? \x27class=\"active\"\x27 : \x27\x27}}><a href=\"{{ path(\x27../\x27 ~ version|url_encode ~ \x27/index.html\x27) }}\" data-version=\"{{ version }}\">{{ version.longname }}</a></li>
                        {% endfor -%}
                        </ul>
                    </li>
                    {% endif -%}
                    <li><a href=\"{{ path(\x27classes.html\x27) }}\">{% trans \x27Classes\x27 %}</a></li>
                    {% if has_namespaces -%}
                    {#  #}<li><a href=\"{{ path(\x27namespaces.html\x27) }}\">{% trans \x27Namespaces\x27 %}</a></li>
                    {% endif -%}
                    <li><a href=\"{{ path(\x27interfaces.html\x27) }}\">{% trans \x27Interfaces\x27 %}</a></li>
                    <li><a href=\"{{ path(\x27traits.html\x27) }}\">{% trans \x27Traits\x27 %}</a></li>
                    <li><a href=\"{{ path(\x27doc-index.html\x27) }}\">{% trans \x27Index\x27 %}</a></li>
                    <li><a href=\"{{ path(\x27search.html\x27) }}\">{% trans \x27Search\x27 %}</a></li>
                </ul>
            </div>
        </div>
    </nav>
{% endblock %}

{% block leftnav %}
    <div id=\"api-tree\"></div>
{% endblock %}

{% block control_panel %}
    <div id=\"control-panel\">
        {% if project.versions|length > 1 %}
            <form action=\"#\">
                <select class=\"form-control\" id=\"version-switcher\" name=\"version\">
                    {% for version in project.versions %}
                        <option
                            value=\"{{ path(\x27../\x27 ~ version|url_encode ~ \x27/index.html\x27) }}\"
                            data-version=\"{{ version }}\" {{ version == project.version ? \x27selected\x27 : \x27\x27}}>{{ version.longname }}</option>
                    {% endfor %}
                </select>
            </form>
        {% endif %}
        <div class=\"search-bar hidden\" id=\"search-progress-bar-container\">
            <div class=\"progress\">
                <div class=\"progress-bar\" role=\"progressbar\" id=\"search-progress-bar\"
                    aria-valuenow=\"0\" aria-valuemin=\"0\" aria-valuemax=\"100\" style=\"width: 0%\"></div>
            </div>
        </div>
        <form id=\"search-form\" action=\"{{ path(\x27search.html\x27) }}\">
            <span class=\"icon icon-search\"></span>
            <input name=\"search\"
                   id=\"doctum-search-auto-complete\"
                   class=\"typeahead form-control\"
                   type=\"search\"
                   placeholder=\"{% trans \x27Search\x27 %}\"
                   spellcheck=\"false\"
                   autocorrect=\"off\"
                   autocomplete=\"off\"
                   autocapitalize=\"off\">
            <div class=\"auto-complete-results\" id=\"auto-complete-results\"></div>
        </form>
    </div>
{% endblock %}

{%- block footer -%}
    <div id=\"footer\">
        {{ \x27Generated by %sDoctum, a API Documentation generator and fork of Sami%s.\x27|trans|format(
            \x27<a href=\"https://github.com/code-lts/doctum\">\x27, \x27</a>\x27
        )|raw }}
        {%- if project.hasFooterLink() -%}
            {% set link = project.getFooterLink() %}
            <br/>
            {{- link.before_text }}
            {%- if link.href is not empty -%}
                {{ \" \" }}<a href=\"{{ link.href }}\" rel=\"{{ link.rel }}\" target=\"{{ link.target }}\">{{ link.link_text }}</a>{{ \" \" }}
            {%- endif -%}
            {{ link.after_text -}}
        {%- endif -%}
    </div>
{%- endblock -%}
", "layout/layout.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\layout\\layout.twig");
    }
}
