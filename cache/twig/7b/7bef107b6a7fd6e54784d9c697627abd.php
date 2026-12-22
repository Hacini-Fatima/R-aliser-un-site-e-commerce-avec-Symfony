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

/* layout/base.twig */
class __TwigTemplate_bd1cb0609e518f5055fa29371af8c6d3 extends Template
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
            'title' => [$this, 'block_title'],
            'head' => [$this, 'block_head'],
            'html' => [$this, 'block_html'],
            'body_class' => [$this, 'block_body_class'],
            'page_id' => [$this, 'block_page_id'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"";
        // line 2
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 2, $this->source); })()), "config", ["language"], "method", false, false, false, 2), "html", null, true);
        yield "\">
<head>
    <meta charset=\"UTF-8\" />
    <meta name=\"robots\" content=\"index, follow, all\" />
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>

    ";
        // line 8
        yield from $this->unwrap()->yieldBlock('head', $context, $blocks);
        // line 21
        yield "
";
        // line 22
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 22, $this->source); })()), "config", ["favicon"], "method", false, false, false, 22)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 23
            yield "        <link rel=\"shortcut icon\" href=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 23, $this->source); })()), "config", ["favicon"], "method", false, false, false, 23), "html", null, true);
            yield "\" />";
        }
        // line 25
        yield "
    ";
        // line 26
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 26, $this->source); })()), "getBaseUrl", [], "method", false, false, false, 26)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 27
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 27, $this->source); })()), "versions", [], "any", false, false, false, 27));
            foreach ($context['_seq'] as $context["_key"] => $context["version"]) {
                // line 28
                yield "<link rel=\"search\"
    ";
                // line 29
                yield "      type=\"application/opensearchdescription+xml\"
    ";
                // line 30
                yield "      href=\"";
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 30, $this->source); })()), "getBaseUrl", [], "method", false, false, false, 30), ["%version%" => $context["version"]]), "html", null, true);
                yield "/opensearch.xml\"
    ";
                // line 31
                yield "      title=\"";
                yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 31, $this->source); })()), "config", ["title"], "method", false, false, false, 31), "html", null, true);
                yield " (";
                yield (string) $this->escaper->escape($context["version"], "html", null, true);
                yield ")\" />
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['version'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
        }
        // line 34
        yield "</head>

";
        // line 36
        yield from $this->unwrap()->yieldBlock('html', $context, $blocks);
        // line 41
        yield "
</html>
";
        return; yield;
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 6, $this->source); })()), "config", ["title"], "method", false, false, false, 6), "html", null, true);
        return; yield;
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_head(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 9
        yield "        <link rel=\"stylesheet\" type=\"text/css\" href=\"";
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "css/bootstrap.min.css"), "html", null, true);
        yield "\">
        <link rel=\"stylesheet\" type=\"text/css\" href=\"";
        // line 10
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "css/bootstrap-theme.min.css"), "html", null, true);
        yield "\">
        <link rel=\"stylesheet\" type=\"text/css\" href=\"";
        // line 11
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "css/doctum.css"), "html", null, true);
        yield "\">
        <link rel=\"stylesheet\" type=\"text/css\" href=\"";
        // line 12
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "fonts/doctum-font.css"), "html", null, true);
        yield "\">
        <script src=\"";
        // line 13
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "js/jquery-3.5.1.slim.min.js"), "html", null, true);
        yield "\"></script>
        <script async defer src=\"";
        // line 14
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "doctum.js"), "html", null, true);
        yield "\"></script>
        <script async defer src=\"";
        // line 15
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "js/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
        <script async defer src=\"";
        // line 16
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "js/autocomplete.min.js"), "html", null, true);
        yield "\"></script>
        <meta name=\"MobileOptimized\" content=\"width\">
        <meta name=\"HandheldFriendly\" content=\"true\">
        <meta name=\"viewport\" content=\"width=device-width,initial-scale=1,maximum-scale=1\">";
        return; yield;
    }

    // line 36
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_html(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 37
        yield "    <body id=\"";
        yield from $this->unwrap()->yieldBlock('body_class', $context, $blocks);
        yield "\" data-name=\"";
        yield from $this->unwrap()->yieldBlock('page_id', $context, $blocks);
        yield "\" data-root-path=\"";
        yield (string) $this->escaper->escape((isset($context["root_path"]) || array_key_exists("root_path", $context) ? $context["root_path"] : (function () { throw new RuntimeError('Variable "root_path" does not exist.', 37, $this->source); })()), "html", null, true);
        yield "\" data-search-index-url=\"";
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "doctum-search.json"), "html", null, true);
        yield "\">
        ";
        // line 38
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 39
        yield "    </body>
";
        return; yield;
    }

    // line 37
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body_class(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "";
        return; yield;
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_page_id(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "";
        return; yield;
    }

    // line 38
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "layout/base.twig";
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
        return array (  230 => 38,  209 => 37,  203 => 39,  201 => 38,  190 => 37,  183 => 36,  174 => 16,  170 => 15,  166 => 14,  162 => 13,  158 => 12,  154 => 11,  150 => 10,  145 => 9,  138 => 8,  127 => 6,  120 => 41,  118 => 36,  114 => 34,  101 => 31,  96 => 30,  93 => 29,  90 => 28,  85 => 27,  83 => 26,  80 => 25,  75 => 23,  73 => 22,  70 => 21,  68 => 8,  63 => 6,  56 => 2,  53 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"{{ project.config(\x27language\x27) }}\">
<head>
    <meta charset=\"UTF-8\" />
    <meta name=\"robots\" content=\"index, follow, all\" />
    <title>{% block title project.config(\x27title\x27) %}</title>

    {% block head %}
        <link rel=\"stylesheet\" type=\"text/css\" href=\"{{ path(\x27css/bootstrap.min.css\x27) }}\">
        <link rel=\"stylesheet\" type=\"text/css\" href=\"{{ path(\x27css/bootstrap-theme.min.css\x27) }}\">
        <link rel=\"stylesheet\" type=\"text/css\" href=\"{{ path(\x27css/doctum.css\x27) }}\">
        <link rel=\"stylesheet\" type=\"text/css\" href=\"{{ path(\x27fonts/doctum-font.css\x27) }}\">
        <script src=\"{{ path(\x27js/jquery-3.5.1.slim.min.js\x27) }}\"></script>
        <script async defer src=\"{{ path(\x27doctum.js\x27) }}\"></script>
        <script async defer src=\"{{ path(\x27js/bootstrap.min.js\x27) }}\"></script>
        <script async defer src=\"{{ path(\x27js/autocomplete.min.js\x27) }}\"></script>
        <meta name=\"MobileOptimized\" content=\"width\">
        <meta name=\"HandheldFriendly\" content=\"true\">
        <meta name=\"viewport\" content=\"width=device-width,initial-scale=1,maximum-scale=1\">
    {%- endblock %}

{##}{% if project.config(\x27favicon\x27) %}
        <link rel=\"shortcut icon\" href=\"{{ project.config(\x27favicon\x27) }}\" />
    {%- endif %}

    {% if project.getBaseUrl() %}
    {#  #}{%- for version in project.versions -%}
    {#  #}<link rel=\"search\"
    {#  #}      type=\"application/opensearchdescription+xml\"
    {#  #}      href=\"{{ project.getBaseUrl()|replace({\x27%version%\x27: version}) }}/opensearch.xml\"
    {#  #}      title=\"{{ project.config(\x27title\x27) }} ({{ version }})\" />
    {#  #}{% endfor -%}
    {% endif %}
</head>

{% block html %}
    <body id=\"{% block body_class \x27\x27 %}\" data-name=\"{% block page_id \x27\x27 %}\" data-root-path=\"{{ root_path }}\" data-search-index-url=\"{{ path(\x27doctum-search.json\x27) }}\">
        {% block content \x27\x27 %}
    </body>
{% endblock %}

</html>
", "layout/base.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\layout\\base.twig");
    }
}
