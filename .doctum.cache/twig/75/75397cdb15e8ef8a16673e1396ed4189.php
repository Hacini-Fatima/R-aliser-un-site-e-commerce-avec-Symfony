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

/* search.twig */
class __TwigTemplate_3f2ca2072228462c2bad042e63cfe928 extends Template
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
            'page_content' => [$this, 'block_page_content'],
            'js_search' => [$this, 'block_js_search'],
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
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search");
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
        yield "search-page";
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
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search");
        // line 9
        yield "</h1>
    </div>

    <p>";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("This page allows you to search through the API documentation for
    specific terms. Enter your search words into the box below and click
    \"submit\". The search will be performed on namespaces, classes, interfaces,
    traits, functions, and methods.");
        // line 15
        yield "</p>

    <form class=\"form-inline\" role=\"form\" action=\"";
        // line 17
        yield (string) $this->escaper->escape($this->extensions['Doctum\Renderer\TwigExtension']->pathForStaticFile($context, "search.html"), "html", null, true);
        yield "\">
        <div class=\"form-group\">
            <label class=\"sr-only\" for=\"search\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search");
        // line 19
        yield "</label>
            <input type=\"search\" class=\"form-control\" name=\"search\" id=\"search\" placeholder=\"";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search");
        // line 20
        yield "\" spellcheck=\"false\" autocorrect=\"off\" autocomplete=\"off\" autocapitalize=\"off\">
        </div>
        <button type=\"submit\" class=\"btn btn-default\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("submit");
        // line 22
        yield "</button>
    </form>

    <h2 id=\"search-results-header\">";
yield \Wdes\phpI18nL10n\Launcher::getPlugin()->gettext("Search Results");
        // line 25
        yield "</h2>
    <div class=\"search-bar hidden\" id=\"search-page-progress-bar-container\">
        <div class=\"progress\">
            <div class=\"progress-bar\" role=\"progressbar\" id=\"search-page-progress-bar\"
                aria-valuenow=\"0\" aria-valuemin=\"0\" aria-valuemax=\"100\" style=\"width: 0%\"></div>
        </div>
    </div>
    <div class=\"container-fluid\" id=\"search-results-container\">
    </div>

    ";
        // line 35
        yield from         $this->unwrap()->yieldBlock("js_search", $context, $blocks);
        yield "

";
        return; yield;
    }

    // line 39
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_js_search(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 40
        yield "    <script type=\"text/javascript\">
        var DoctumSearch = {
            /** @var boolean */
            pageFullyLoaded: false,
            /** @var string|null */
            searchTerm: null,
            /** @var autoComplete|null */
            autoCompleteJS: null,
            /** @var HTMLElement|null */
            doctumSearchPageAutoCompleteProgressBarContainer: null,
            /** @var HTMLElement|null */
            doctumSearchPageAutoCompleteProgressBar: null,
            searchTypeClasses: {
                \x27";
        // line 53
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Namespace"), "js"), "html", null, true);
        yield "\x27: \x27label-default\x27,
                \x27";
        // line 54
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Class"), "js"), "html", null, true);
        yield "\x27: \x27label-info\x27,
                \x27";
        // line 55
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Trait"), "js"), "html", null, true);
        yield "\x27: \x27label-success\x27,
                \x27";
        // line 56
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Interface"), "js"), "html", null, true);
        yield "\x27: \x27label-primary\x27,
                \x27";
        // line 57
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Method"), "js"), "html", null, true);
        yield "\x27: \x27label-danger\x27,
                \x27";
        // line 58
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Function"), "js"), "html", null, true);
        yield "\x27: \x27label-danger\x27,
                \x27_\x27: \x27label-warning\x27
            },
            longTypes: {
                \x27N\x27: \x27";
        // line 62
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Namespace"), "js"), "html", null, true);
        yield "\x27,
                \x27C\x27: \x27";
        // line 63
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Class"), "js"), "html", null, true);
        yield "\x27,
                \x27T\x27: \x27";
        // line 64
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Trait"), "js"), "html", null, true);
        yield "\x27,
                \x27I\x27: \x27";
        // line 65
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Interface"), "js"), "html", null, true);
        yield "\x27,
                \x27M\x27: \x27";
        // line 66
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Method"), "js"), "html", null, true);
        yield "\x27,
                \x27F\x27: \x27";
        // line 67
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Function"), "js"), "html", null, true);
        yield "\x27,
                \x27_\x27: \x27label-warning\x27
            },
            /**
             * Cleans the provided term. If no term is provided, then one is
             * grabbed from the query string \"search\" parameter.
             */
            cleanSearchTerm: function(term) {
                // Grab from the query string
                if (typeof term === \x27undefined\x27) {
                    var name = \x27search\x27;
                    var regex = new RegExp(\"[\\\\?&]\" + name + \"=([^&#]*)\");
                    var results = regex.exec(location.search);
                    if (results === null) {
                        return null;
                    }
                    term = decodeURIComponent(results[1].replace(/\\+/g, \" \"));
                }

                return term.replace(/<(?:.|\\n)*?>/gm, \x27\x27);
            },
            /**
             * Get a search class for a specific type
             */
            getSearchClass: function(type) {
                return DoctumSearch.searchTypeClasses[type] || DoctumSearch.searchTypeClasses[\x27_\x27];
            },
            /**
             * Get the long type name
             */
            getLongType: function(type) {
                return DoctumSearch.longTypes[type] || DoctumSearch.longTypes[\x27_\x27];
            },
            pageFullyLoaded: function (event) {// Will get fired by the main doctum.js script
                DoctumSearch.searchTerm = DoctumSearch.cleanSearchTerm();
                DoctumSearch.searchTermForEngine = Doctum.cleanSearchQuery(DoctumSearch.searchTerm);
                DoctumSearch.doctumSearchPageAutoCompleteProgressBarContainer = document.getElementById(\x27search-page-progress-bar-container\x27);
                DoctumSearch.doctumSearchPageAutoCompleteProgressBar = document.getElementById(\x27search-page-progress-bar\x27);
                DoctumSearch.pageFullyLoaded = true;
                DoctumSearch.launchSearch();
            },
            showNoResults: function() {
                document.getElementById(\x27search-results-container\x27).innerText = \x27";
        // line 109
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("No results were found"), "js"), "html", null, true);
        yield "\x27;
            },
            launchSearch: function (event) {
                if (
                    DoctumSearch.searchTermForEngine === null
                    || (typeof DoctumSearch.searchTermForEngine === \x27string\x27 && DoctumSearch.searchTermForEngine.length === 0)
                    || typeof DoctumSearch.searchTermForEngine !== \x27string\x27
                ) {
                    document.getElementById(\x27search-results-header\x27).className = \x27hidden\x27;
                    // Stop the process here
                    return;
                }
                // Set back backslashes to non escaped backslashes
                document.getElementById(\x27search\x27).value = DoctumSearch.searchTermForEngine.replace(/\\\\\\\\/g, \x27\\\\\x27);

                // Check if the lib is loaded
                if (typeof autoComplete === \x27function\x27) {
                    DoctumSearch.bootAutoComplete();
                }
            },
            bootAutoComplete: function () {
                DoctumSearch.autoCompleteJS = new autoComplete(
                    {
                        selector: \x27#search\x27,
                        searchEngine: function (query, record) {
                            return Doctum.searchEngine(query, record);
                        },
                        submit: true,
                        data: {
                            src: function (q) {
                                return Doctum.loadAutoCompleteData(q);
                            },
                            keys: [\x27n\x27],// Data \x27Object\x27 key to be searched
                            cache: false, // Is not compatible with async fetch of data
                        },
                        query: (input) => {
                            return Doctum.cleanSearchQuery(input);
                        },
                        trigger: (query) => {
                            return Doctum.cleanSearchQuery(query).length > 0;
                        },
                        resultsList: {
                            tag: \x27ul\x27,
                            class: \x27search-results\x27,
                            destination: \x27#search-results-container\x27,
                            position: \x27afterbegin\x27,
                            maxResults: 500,
                            noResults: false,
                        },
                        resultItem: {
                            tag: \x27li\x27,
                            class: \x27search-results-result\x27,
                            highlight: \x27search-results-highlight\x27,
                            selected: \x27search-results-selected\x27,
                            element: function (item, data) {
                                item.innerHTML = \x27\x27;// Clean up the content
                                var elementH2 = document.createElement(\x27h2\x27);
                                elementH2.className = \x27clearfix\x27;

                                var elementLink = document.createElement(\x27a\x27);
                                elementLink.innerText = data.value.n;
                                elementLink.href = data.value.p;
                                elementH2.appendChild(elementLink);

                                var longType = DoctumSearch.getLongType(data.value.t);
                                var className = DoctumSearch.getSearchClass(longType);

                                var divElement = document.createElement(\x27div\x27);
                                divElement.className = \x27search-type type-\x27 + longType;
                                var divSpanElement = document.createElement(\x27span\x27);
                                divSpanElement.className = \x27pull-right label \x27 + className;
                                divSpanElement.innerText = longType;
                                divElement.appendChild(divSpanElement);
                                elementH2.appendChild(divElement);

                                item.appendChild(elementH2);

                                if (typeof data.value.f === \x27object\x27) {
                                    var fromElement = document.createElement(\x27div\x27);
                                    fromElement.className = \x27search-from\x27;
                                    fromElement.innerText = \x27";
        // line 189
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("from "), "js"), "html", null, true);
        yield "\x27;
                                    var fromElementLink = document.createElement(\x27a\x27);
                                    fromElementLink.href = data.value.f.p;
                                    fromElementLink.innerText = data.value.f.n;
                                    fromElement.appendChild(fromElementLink);
                                    item.appendChild(fromElement);
                                }

                                var divSearchDescription = document.createElement(\x27div\x27);
                                divSearchDescription.className = \x27search-description\x27;
                                if (data.value.t === \x27N\x27) {// Is a namespace
                                    data.value.d = \x27";
        // line 200
        yield (string) $this->escaper->escape($this->escaper->escape(\Wdes\phpI18nL10n\Launcher::gettext("Namespace %s"), "js"), "html", null, true);
        yield "\x27.replace(\x27%s\x27, data.value.n);
                                }
                                if (typeof data.value.d === \x27string\x27) {
                                    var paragraphElement = document.createElement(\x27p\x27);
                                    paragraphElement.innerHTML = data.value.d;
                                    divSearchDescription.appendChild(paragraphElement);
                                }
                                item.appendChild(divSearchDescription);
                            },
                        },
                    }
                );
                Doctum.markInProgress();
                DoctumSearch.autoCompleteJS.start(DoctumSearch.searchTerm);
                DoctumSearch.autoCompleteJS.unInit();// Stop the work, wait for the user to hit submit
                document.getElementById(\x27search\x27).addEventListener(\x27results\x27, function (event) {
                    Doctum.markProgressFinished();
                    if (event.detail.results.length === 0) {
                        DoctumSearch.showNoResults();
                    }
                });
            }
        };
    </script>
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "search.twig";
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
        return array (  371 => 200,  357 => 189,  274 => 109,  229 => 67,  225 => 66,  221 => 65,  217 => 64,  213 => 63,  209 => 62,  202 => 58,  198 => 57,  194 => 56,  190 => 55,  186 => 54,  182 => 53,  167 => 40,  160 => 39,  152 => 35,  140 => 25,  134 => 22,  129 => 20,  125 => 19,  119 => 17,  115 => 15,  106 => 9,  101 => 7,  94 => 6,  83 => 4,  70 => 3,  60 => 1,  58 => 2,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"layout/layout.twig\" %}
{% from \"macros.twig\" import class_link, namespace_link, method_link, property_link %}
{% block title %}{% trans \x27Search\x27 %} | {{ parent() }}{% endblock %}
{% block body_class \x27search-page\x27 %}

{% block page_content %}

    <div class=\"page-header\">
        <h1>{% trans \x27Search\x27 %}</h1>
    </div>

    <p>{% trans \x27This page allows you to search through the API documentation for
    specific terms. Enter your search words into the box below and click
    \"submit\". The search will be performed on namespaces, classes, interfaces,
    traits, functions, and methods.\x27 %}</p>

    <form class=\"form-inline\" role=\"form\" action=\"{{ path(\x27search.html\x27) }}\">
        <div class=\"form-group\">
            <label class=\"sr-only\" for=\"search\">{% trans \x27Search\x27 %}</label>
            <input type=\"search\" class=\"form-control\" name=\"search\" id=\"search\" placeholder=\"{% trans \x27Search\x27 %}\" spellcheck=\"false\" autocorrect=\"off\" autocomplete=\"off\" autocapitalize=\"off\">
        </div>
        <button type=\"submit\" class=\"btn btn-default\">{% trans \x27submit\x27 %}</button>
    </form>

    <h2 id=\"search-results-header\">{% trans \x27Search Results\x27 %}</h2>
    <div class=\"search-bar hidden\" id=\"search-page-progress-bar-container\">
        <div class=\"progress\">
            <div class=\"progress-bar\" role=\"progressbar\" id=\"search-page-progress-bar\"
                aria-valuenow=\"0\" aria-valuemin=\"0\" aria-valuemax=\"100\" style=\"width: 0%\"></div>
        </div>
    </div>
    <div class=\"container-fluid\" id=\"search-results-container\">
    </div>

    {{ block(\x27js_search\x27) }}

{% endblock %}

{% block js_search %}
    <script type=\"text/javascript\">
        var DoctumSearch = {
            /** @var boolean */
            pageFullyLoaded: false,
            /** @var string|null */
            searchTerm: null,
            /** @var autoComplete|null */
            autoCompleteJS: null,
            /** @var HTMLElement|null */
            doctumSearchPageAutoCompleteProgressBarContainer: null,
            /** @var HTMLElement|null */
            doctumSearchPageAutoCompleteProgressBar: null,
            searchTypeClasses: {
                \x27{{ \x27Namespace\x27|trans|escape(\x27js\x27) }}\x27: \x27label-default\x27,
                \x27{{ \x27Class\x27|trans|escape(\x27js\x27) }}\x27: \x27label-info\x27,
                \x27{{ \x27Trait\x27|trans|escape(\x27js\x27) }}\x27: \x27label-success\x27,
                \x27{{ \x27Interface\x27|trans|escape(\x27js\x27) }}\x27: \x27label-primary\x27,
                \x27{{ \x27Method\x27|trans|escape(\x27js\x27) }}\x27: \x27label-danger\x27,
                \x27{{ \x27Function\x27|trans|escape(\x27js\x27) }}\x27: \x27label-danger\x27,
                \x27_\x27: \x27label-warning\x27
            },
            longTypes: {
                \x27N\x27: \x27{{ \x27Namespace\x27|trans|escape(\x27js\x27) }}\x27,
                \x27C\x27: \x27{{ \x27Class\x27|trans|escape(\x27js\x27) }}\x27,
                \x27T\x27: \x27{{ \x27Trait\x27|trans|escape(\x27js\x27) }}\x27,
                \x27I\x27: \x27{{ \x27Interface\x27|trans|escape(\x27js\x27) }}\x27,
                \x27M\x27: \x27{{ \x27Method\x27|trans|escape(\x27js\x27) }}\x27,
                \x27F\x27: \x27{{ \x27Function\x27|trans|escape(\x27js\x27) }}\x27,
                \x27_\x27: \x27label-warning\x27
            },
            /**
             * Cleans the provided term. If no term is provided, then one is
             * grabbed from the query string \"search\" parameter.
             */
            cleanSearchTerm: function(term) {
                // Grab from the query string
                if (typeof term === \x27undefined\x27) {
                    var name = \x27search\x27;
                    var regex = new RegExp(\"[\\\\?&]\" + name + \"=([^&#]*)\");
                    var results = regex.exec(location.search);
                    if (results === null) {
                        return null;
                    }
                    term = decodeURIComponent(results[1].replace(/\\+/g, \" \"));
                }

                return term.replace(/<(?:.|\\n)*?>/gm, \x27\x27);
            },
            /**
             * Get a search class for a specific type
             */
            getSearchClass: function(type) {
                return DoctumSearch.searchTypeClasses[type] || DoctumSearch.searchTypeClasses[\x27_\x27];
            },
            /**
             * Get the long type name
             */
            getLongType: function(type) {
                return DoctumSearch.longTypes[type] || DoctumSearch.longTypes[\x27_\x27];
            },
            pageFullyLoaded: function (event) {// Will get fired by the main doctum.js script
                DoctumSearch.searchTerm = DoctumSearch.cleanSearchTerm();
                DoctumSearch.searchTermForEngine = Doctum.cleanSearchQuery(DoctumSearch.searchTerm);
                DoctumSearch.doctumSearchPageAutoCompleteProgressBarContainer = document.getElementById(\x27search-page-progress-bar-container\x27);
                DoctumSearch.doctumSearchPageAutoCompleteProgressBar = document.getElementById(\x27search-page-progress-bar\x27);
                DoctumSearch.pageFullyLoaded = true;
                DoctumSearch.launchSearch();
            },
            showNoResults: function() {
                document.getElementById(\x27search-results-container\x27).innerText = \x27{{ \x27No results were found\x27|trans|escape(\x27js\x27) }}\x27;
            },
            launchSearch: function (event) {
                if (
                    DoctumSearch.searchTermForEngine === null
                    || (typeof DoctumSearch.searchTermForEngine === \x27string\x27 && DoctumSearch.searchTermForEngine.length === 0)
                    || typeof DoctumSearch.searchTermForEngine !== \x27string\x27
                ) {
                    document.getElementById(\x27search-results-header\x27).className = \x27hidden\x27;
                    // Stop the process here
                    return;
                }
                // Set back backslashes to non escaped backslashes
                document.getElementById(\x27search\x27).value = DoctumSearch.searchTermForEngine.replace(/\\\\\\\\/g, \x27\\\\\x27);

                // Check if the lib is loaded
                if (typeof autoComplete === \x27function\x27) {
                    DoctumSearch.bootAutoComplete();
                }
            },
            bootAutoComplete: function () {
                DoctumSearch.autoCompleteJS = new autoComplete(
                    {
                        selector: \x27#search\x27,
                        searchEngine: function (query, record) {
                            return Doctum.searchEngine(query, record);
                        },
                        submit: true,
                        data: {
                            src: function (q) {
                                return Doctum.loadAutoCompleteData(q);
                            },
                            keys: [\x27n\x27],// Data \x27Object\x27 key to be searched
                            cache: false, // Is not compatible with async fetch of data
                        },
                        query: (input) => {
                            return Doctum.cleanSearchQuery(input);
                        },
                        trigger: (query) => {
                            return Doctum.cleanSearchQuery(query).length > 0;
                        },
                        resultsList: {
                            tag: \x27ul\x27,
                            class: \x27search-results\x27,
                            destination: \x27#search-results-container\x27,
                            position: \x27afterbegin\x27,
                            maxResults: 500,
                            noResults: false,
                        },
                        resultItem: {
                            tag: \x27li\x27,
                            class: \x27search-results-result\x27,
                            highlight: \x27search-results-highlight\x27,
                            selected: \x27search-results-selected\x27,
                            element: function (item, data) {
                                item.innerHTML = \x27\x27;// Clean up the content
                                var elementH2 = document.createElement(\x27h2\x27);
                                elementH2.className = \x27clearfix\x27;

                                var elementLink = document.createElement(\x27a\x27);
                                elementLink.innerText = data.value.n;
                                elementLink.href = data.value.p;
                                elementH2.appendChild(elementLink);

                                var longType = DoctumSearch.getLongType(data.value.t);
                                var className = DoctumSearch.getSearchClass(longType);

                                var divElement = document.createElement(\x27div\x27);
                                divElement.className = \x27search-type type-\x27 + longType;
                                var divSpanElement = document.createElement(\x27span\x27);
                                divSpanElement.className = \x27pull-right label \x27 + className;
                                divSpanElement.innerText = longType;
                                divElement.appendChild(divSpanElement);
                                elementH2.appendChild(divElement);

                                item.appendChild(elementH2);

                                if (typeof data.value.f === \x27object\x27) {
                                    var fromElement = document.createElement(\x27div\x27);
                                    fromElement.className = \x27search-from\x27;
                                    fromElement.innerText = \x27{{ \x27from \x27|trans|escape(\x27js\x27) }}\x27;
                                    var fromElementLink = document.createElement(\x27a\x27);
                                    fromElementLink.href = data.value.f.p;
                                    fromElementLink.innerText = data.value.f.n;
                                    fromElement.appendChild(fromElementLink);
                                    item.appendChild(fromElement);
                                }

                                var divSearchDescription = document.createElement(\x27div\x27);
                                divSearchDescription.className = \x27search-description\x27;
                                if (data.value.t === \x27N\x27) {// Is a namespace
                                    data.value.d = \x27{{ \x27Namespace %s\x27|trans|escape(\x27js\x27) }}\x27.replace(\x27%s\x27, data.value.n);
                                }
                                if (typeof data.value.d === \x27string\x27) {
                                    var paragraphElement = document.createElement(\x27p\x27);
                                    paragraphElement.innerHTML = data.value.d;
                                    divSearchDescription.appendChild(paragraphElement);
                                }
                                item.appendChild(divSearchDescription);
                            },
                        },
                    }
                );
                Doctum.markInProgress();
                DoctumSearch.autoCompleteJS.start(DoctumSearch.searchTerm);
                DoctumSearch.autoCompleteJS.unInit();// Stop the work, wait for the user to hit submit
                document.getElementById(\x27search\x27).addEventListener(\x27results\x27, function (event) {
                    Doctum.markProgressFinished();
                    if (event.detail.results.length === 0) {
                        DoctumSearch.showNoResults();
                    }
                });
            }
        };
    </script>
{% endblock %}
", "search.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\search.twig");
    }
}
