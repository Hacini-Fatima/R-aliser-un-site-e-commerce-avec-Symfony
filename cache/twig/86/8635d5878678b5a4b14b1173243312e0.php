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

/* interfaces.twig */
class __TwigTemplate_4db16d8567c057dcf4cdbba1a96bb35b extends Template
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
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Interfaces");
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
        yield "interfaces";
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
        yield "    <div class=\"page-header\">
        <h1>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Interfaces");
        // line 8
        yield "</h1>
    </div>

    ";
        // line 11
        yield (string) ($macros["_v0"] ?? $this->throwUninitializedMacroNamespace(2))->call("render_classes", [(isset($context["interfaces"]) || array_key_exists("interfaces", $context) ? $context["interfaces"] : (function () { throw new RuntimeError('Variable "interfaces" does not exist.', 11, $this->source); })())], $context, 11, $this->source);
        yield "
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "interfaces.twig";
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
        return array (  106 => 11,  101 => 8,  97 => 7,  90 => 6,  79 => 4,  66 => 3,  56 => 1,  54 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"layout/layout.twig\" %}
{% from \"macros.twig\" import render_classes %}
{% block title %}{% trans \x27Interfaces\x27 %} | {{ parent() }}{% endblock %}
{% block body_class \x27interfaces\x27 %}

{% block page_content %}
    <div class=\"page-header\">
        <h1>{% trans \x27Interfaces\x27 %}</h1>
    </div>

    {{ render_classes(interfaces) }}
{% endblock %}
", "interfaces.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\interfaces.twig");
    }
}
