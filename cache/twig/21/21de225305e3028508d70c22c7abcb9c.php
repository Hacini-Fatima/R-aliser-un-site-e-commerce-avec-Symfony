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

/* doctum.js.twig */
class __TwigTemplate_5d930f248f0ad0e9a6325c17f58128e7 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "var Doctum = {
    treeJson: ";
        // line 2
        yield (string) (isset($context["tree"]) || array_key_exists("tree", $context) ? $context["tree"] : (function () { throw new RuntimeError('Variable "tree" does not exist.', 2, $this->source); })());
        yield ",
    ";
        // line 75
        yield "/** @var boolean */
    treeLoaded: false,
    /** @var boolean */
    listenersRegistered: false,
    autoCompleteData: null,
    /** @var boolean */
    autoCompleteLoading: false,
    /** @var boolean */
    autoCompleteLoaded: false,
    /** @var string|null */
    rootPath: null,
    /** @var string|null */
    autoCompleteDataUrl: null,
    /** @var HTMLElement|null */
    doctumSearchAutoComplete: null,
    /** @var HTMLElement|null */
    doctumSearchAutoCompleteProgressBarContainer: null,
    /** @var HTMLElement|null */
    doctumSearchAutoCompleteProgressBar: null,
    /** @var number */
    doctumSearchAutoCompleteProgressBarPercent: 0,
    /** @var autoComplete|null */
    autoCompleteJS: null,
    querySearchSecurityRegex: /([^0-9a-zA-Z:\\\\\\\\_\\s])/gi,
    buildTreeNode: function (treeNode, htmlNode, treeOpenLevel) {
        var ulNode = document.createElement(\x27ul\x27);
        for (var childKey in treeNode.c) {
            var child = treeNode.c[childKey];
            var liClass = document.createElement(\x27li\x27);
            var hasChildren = child.hasOwnProperty(\x27c\x27);
            var nodeSpecialName = (hasChildren ? \x27namespace:\x27 : \x27class:\x27) + child.p.replace(/\\//g, \x27_\x27);
            liClass.setAttribute(\x27data-name\x27, nodeSpecialName);

            // Create the node that will have the text
            var divHd = document.createElement(\x27div\x27);
            var levelCss = child.l - 1;
            divHd.className = hasChildren ? \x27hd\x27 : \x27hd leaf\x27;
            divHd.style.paddingLeft = (hasChildren ? (levelCss * 18) : (8 + (levelCss * 18))) + \x27px\x27;
            if (hasChildren) {
                if (child.l <= treeOpenLevel) {
                    liClass.className = \x27opened\x27;
                }
                var spanIcon = document.createElement(\x27span\x27);
                spanIcon.className = \x27icon icon-play\x27;
                divHd.appendChild(spanIcon);
            }
            var aLink = document.createElement(\x27a\x27);

            // Edit the HTML link to work correctly based on the current depth
            aLink.href = Doctum.rootPath + child.p + \x27.html\x27;
            aLink.innerText = child.n;
            divHd.appendChild(aLink);
            liClass.appendChild(divHd);

            // It has children
            if (hasChildren) {
                var divBd = document.createElement(\x27div\x27);
                divBd.className = \x27bd\x27;
                Doctum.buildTreeNode(child, divBd, treeOpenLevel);
                liClass.appendChild(divBd);
            }
            ulNode.appendChild(liClass);
        }
        htmlNode.appendChild(ulNode);
    },
    initListeners: function () {
        if (Doctum.listenersRegistered) {
            // Quick exit, already registered
            return;
        }
        ";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 75, $this->source); })()), "versions", [], "any", false, false, false, 75)) > 1)) {
            // line 76
            yield "        ";
            // line 77
            yield "        var versionSwitcher = document.getElementById(\x27version-switcher\x27);
        if (versionSwitcher !== null) {
            var currentVersion = versionSwitcher.options[versionSwitcher.selectedIndex].dataset.version;
            versionSwitcher.addEventListener(\x27change\x27, function (event) {
                var targetVersion = event.target.options[event.target.selectedIndex].dataset.version;
                var candidateUrl = window.location.pathname.replace(currentVersion, targetVersion);
                // Check if the page exists before redirecting to it
                var testRequest = new XMLHttpRequest();
                testRequest.open(\x27HEAD\x27, candidateUrl, false);
                testRequest.send();
                if (testRequest.status < 200 || testRequest.status > 399) {
                    window.location = candidateUrl;
                } else {
                    // otherwise reroute to the home page of the new version
                    window.location = this.value;
                }
            });
        }
        ";
        }
        // line 96
        yield "        ";
        // line 271
        yield "Doctum.listenersRegistered = true;
    },
    loadTree: function () {
        if (Doctum.treeLoaded) {
            // Quick exit, already registered
            return;
        }
        Doctum.rootPath = document.body.getAttribute(\x27data-root-path\x27);
        Doctum.buildTreeNode(Doctum.treeJson.tree, document.getElementById(\x27api-tree\x27), Doctum.treeJson.treeOpenLevel);

        // Toggle left-nav divs on click
        \$(\x27#api-tree .hd span\x27).on(\x27click\x27, function () {
            \$(this).parent().parent().toggleClass(\x27opened\x27);
        });

        // Expand the parent namespaces of the current page.
        var expected = \$(\x27body\x27).attr(\x27data-name\x27);

        if (expected) {
            // Open the currently selected node and its parents.
            var container = \$(\x27#api-tree\x27);
            var node = \$(\x27#api-tree li[data-name=\"\x27 + expected + \x27\"]\x27);
            // Node might not be found when simulating namespaces
            if (node.length > 0) {
                node.addClass(\x27active\x27).addClass(\x27opened\x27);
                node.parents(\x27li\x27).addClass(\x27opened\x27);
                var scrollPos = node.offset().top - container.offset().top + container.scrollTop();
                // Position the item nearer to the top of the screen.
                scrollPos -= 200;
                container.scrollTop(scrollPos);
            }
        }
        Doctum.treeLoaded = true;
    },
    pagePartiallyLoaded: function (event) {
        Doctum.initListeners();
        Doctum.loadTree();
        Doctum.loadAutoComplete();
    },
    pageFullyLoaded: function (event) {
        // it may not have received DOMContentLoaded event
        Doctum.initListeners();
        Doctum.loadTree();
        Doctum.loadAutoComplete();
        // Fire the event in the search page too
        if (typeof DoctumSearch === \x27object\x27) {
            DoctumSearch.pageFullyLoaded();
        }
    },
    loadAutoComplete: function () {
        if (Doctum.autoCompleteLoaded) {
            // Quick exit, already loaded
            return;
        }
        Doctum.autoCompleteDataUrl = document.body.getAttribute(\x27data-search-index-url\x27);
        Doctum.doctumSearchAutoComplete = document.getElementById(\x27doctum-search-auto-complete\x27);
        Doctum.doctumSearchAutoCompleteProgressBarContainer = document.getElementById(\x27search-progress-bar-container\x27);
        Doctum.doctumSearchAutoCompleteProgressBar = document.getElementById(\x27search-progress-bar\x27);
        if (Doctum.doctumSearchAutoComplete !== null) {
            // Wait for it to be loaded
            Doctum.doctumSearchAutoComplete.addEventListener(\x27init\x27, function (_) {
                Doctum.autoCompleteLoaded = true;
                Doctum.doctumSearchAutoComplete.addEventListener(\x27selection\x27, function (event) {
                    // Go to selection page
                    window.location = Doctum.rootPath + event.detail.selection.value.p;
                });
                Doctum.doctumSearchAutoComplete.addEventListener(\x27navigate\x27, function (event) {
                    // Set selection in text box
                    if (typeof event.detail.selection.value === \x27object\x27) {
                        Doctum.doctumSearchAutoComplete.value = event.detail.selection.value.n;
                    }
                });
                Doctum.doctumSearchAutoComplete.addEventListener(\x27results\x27, function (event) {
                    Doctum.markProgressFinished();
                });
            });
        }
        // Check if the lib is loaded
        if (typeof autoComplete === \x27function\x27) {
            Doctum.bootAutoComplete();
        }
    },
    markInProgress: function () {
            Doctum.doctumSearchAutoCompleteProgressBarContainer.className = \x27search-bar\x27;
            Doctum.doctumSearchAutoCompleteProgressBar.className = \x27progress-bar indeterminate\x27;
            if (typeof DoctumSearch === \x27object\x27 && DoctumSearch.pageFullyLoaded) {
                DoctumSearch.doctumSearchPageAutoCompleteProgressBarContainer.className = \x27search-bar\x27;
                DoctumSearch.doctumSearchPageAutoCompleteProgressBar.className = \x27progress-bar indeterminate\x27;
            }
    },
    markProgressFinished: function () {
        Doctum.doctumSearchAutoCompleteProgressBarContainer.className = \x27search-bar hidden\x27;
        Doctum.doctumSearchAutoCompleteProgressBar.className = \x27progress-bar\x27;
        if (typeof DoctumSearch === \x27object\x27 && DoctumSearch.pageFullyLoaded) {
            DoctumSearch.doctumSearchPageAutoCompleteProgressBarContainer.className = \x27search-bar hidden\x27;
            DoctumSearch.doctumSearchPageAutoCompleteProgressBar.className = \x27progress-bar\x27;
        }
    },
    makeProgess: function () {
        Doctum.makeProgressOnProgressBar(
            Doctum.doctumSearchAutoCompleteProgressBarPercent,
            Doctum.doctumSearchAutoCompleteProgressBar
        );
        if (typeof DoctumSearch === \x27object\x27 && DoctumSearch.pageFullyLoaded) {
            Doctum.makeProgressOnProgressBar(
                Doctum.doctumSearchAutoCompleteProgressBarPercent,
                DoctumSearch.doctumSearchPageAutoCompleteProgressBar
            );
        }
    },
    loadAutoCompleteData: function (query) {
        return new Promise(function (resolve, reject) {
            if (Doctum.autoCompleteData !== null) {
                resolve(Doctum.autoCompleteData);
                return;
            }
            Doctum.markInProgress();
            function reqListener() {
                Doctum.autoCompleteLoading = false;
                Doctum.autoCompleteData = JSON.parse(this.responseText).items;
                Doctum.markProgressFinished();

                setTimeout(function () {
                    resolve(Doctum.autoCompleteData);
                }, 50);// Let the UI render once before sending the results for processing. This gives time to the progress bar to hide
            }
            function reqError(err) {
                Doctum.autoCompleteLoading = false;
                Doctum.autoCompleteData = null;
                console.error(err);
                reject(err);
            }

            var oReq = new XMLHttpRequest();
            oReq.onload = reqListener;
            oReq.onerror = reqError;
            oReq.onprogress = function (pe) {
                if (pe.lengthComputable) {
                    Doctum.doctumSearchAutoCompleteProgressBarPercent = parseInt(pe.loaded / pe.total * 100, 10);
                    Doctum.makeProgess();
                }
            };
            oReq.onloadend = function (_) {
                Doctum.markProgressFinished();
            };
            oReq.open(\x27get\x27, Doctum.autoCompleteDataUrl, true);
            oReq.send();
        });
    },
    /**
     * Make some progress on a progress bar
     *
     * @param number percentage
     * @param HTMLElement progressBar
     * @return void
     */
    makeProgressOnProgressBar: function(percentage, progressBar) {
        progressBar.className = \x27progress-bar\x27;
        progressBar.style.width = percentage + \x27%\x27;
        progressBar.setAttribute(
            \x27aria-valuenow\x27, percentage
        );
    },
    searchEngine: function (query, record) {
        if (typeof query !== \x27string\x27) {
            return \x27\x27;
        }
        // replace all (mode = g) spaces and non breaking spaces (\\s) by pipes
        // g = global mode to mark also the second word searched
        // i = case insensitive
        // how this function works:
        // First: search if the query has the keywords in sequence
        // Second: replace the keywords by a mark and leave all the text in between non marked
        ";
        // line 354
        yield "
        if (record.match(new RegExp(\x27(\x27 + query.replace(/\\s/g, \x27).*(\x27) + \x27)\x27, \x27gi\x27)) === null) {
            return \x27\x27;// Does not match
        }

        var replacedRecord = record.replace(new RegExp(\x27(\x27 + query.replace(/\\s/g, \x27|\x27) + \x27)\x27, \x27gi\x27), function (group) {
            return \x27<mark class=\"auto-complete-highlight\">\x27 + group + \x27</mark>\x27;
        });

        if (replacedRecord !== record) {
            return replacedRecord;// This should not happen but just in case there was no match done
        }

        return \x27\x27;
    },
    /**
     * Clean the search query
     *
     * @param string|null query
     * @return string
     */
    cleanSearchQuery: function (query) {
        if (typeof query !== \x27string\x27) {
            return \x27\x27;
        }
        // replace any chars that could lead to injecting code in our regex
        // remove start or end spaces
        // replace backslashes by an escaped version, use case in search: \\myRootFunction
        return query.replace(Doctum.querySearchSecurityRegex, \x27\x27).trim().replace(/\\\\/g, \x27\\\\\\\\\x27);
    },
    bootAutoComplete: function () {
        Doctum.autoCompleteJS = new autoComplete(
            {
                selector: \x27#doctum-search-auto-complete\x27,
                searchEngine: function (query, record) {
                    return Doctum.searchEngine(query, record);
                },
                submit: true,
                data: {
                    src: function (q) {
                        Doctum.markInProgress();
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
                    class: \x27auto-complete-dropdown-menu\x27,
                    destination: \x27#auto-complete-results\x27,
                    position: \x27afterbegin\x27,
                    maxResults: 500,
                    noResults: false,
                },
                resultItem: {
                    tag: \x27li\x27,
                    class: \x27auto-complete-result\x27,
                    highlight: \x27auto-complete-highlight\x27,
                    selected: \x27auto-complete-selected\x27
                },
            }
        );
    }
};


document.addEventListener(\x27DOMContentLoaded\x27, Doctum.pagePartiallyLoaded, false);
window.addEventListener(\x27load\x27, Doctum.pageFullyLoaded, false);
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "doctum.js.twig";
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
        return array (  324 => 354,  149 => 271,  147 => 96,  126 => 77,  124 => 76,  51 => 75,  47 => 2,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("var Doctum = {
    treeJson: {{ tree|raw }},
    {% verbatim -%}
    /** @var boolean */
    treeLoaded: false,
    /** @var boolean */
    listenersRegistered: false,
    autoCompleteData: null,
    /** @var boolean */
    autoCompleteLoading: false,
    /** @var boolean */
    autoCompleteLoaded: false,
    /** @var string|null */
    rootPath: null,
    /** @var string|null */
    autoCompleteDataUrl: null,
    /** @var HTMLElement|null */
    doctumSearchAutoComplete: null,
    /** @var HTMLElement|null */
    doctumSearchAutoCompleteProgressBarContainer: null,
    /** @var HTMLElement|null */
    doctumSearchAutoCompleteProgressBar: null,
    /** @var number */
    doctumSearchAutoCompleteProgressBarPercent: 0,
    /** @var autoComplete|null */
    autoCompleteJS: null,
    querySearchSecurityRegex: /([^0-9a-zA-Z:\\\\\\\\_\\s])/gi,
    buildTreeNode: function (treeNode, htmlNode, treeOpenLevel) {
        var ulNode = document.createElement(\x27ul\x27);
        for (var childKey in treeNode.c) {
            var child = treeNode.c[childKey];
            var liClass = document.createElement(\x27li\x27);
            var hasChildren = child.hasOwnProperty(\x27c\x27);
            var nodeSpecialName = (hasChildren ? \x27namespace:\x27 : \x27class:\x27) + child.p.replace(/\\//g, \x27_\x27);
            liClass.setAttribute(\x27data-name\x27, nodeSpecialName);

            // Create the node that will have the text
            var divHd = document.createElement(\x27div\x27);
            var levelCss = child.l - 1;
            divHd.className = hasChildren ? \x27hd\x27 : \x27hd leaf\x27;
            divHd.style.paddingLeft = (hasChildren ? (levelCss * 18) : (8 + (levelCss * 18))) + \x27px\x27;
            if (hasChildren) {
                if (child.l <= treeOpenLevel) {
                    liClass.className = \x27opened\x27;
                }
                var spanIcon = document.createElement(\x27span\x27);
                spanIcon.className = \x27icon icon-play\x27;
                divHd.appendChild(spanIcon);
            }
            var aLink = document.createElement(\x27a\x27);

            // Edit the HTML link to work correctly based on the current depth
            aLink.href = Doctum.rootPath + child.p + \x27.html\x27;
            aLink.innerText = child.n;
            divHd.appendChild(aLink);
            liClass.appendChild(divHd);

            // It has children
            if (hasChildren) {
                var divBd = document.createElement(\x27div\x27);
                divBd.className = \x27bd\x27;
                Doctum.buildTreeNode(child, divBd, treeOpenLevel);
                liClass.appendChild(divBd);
            }
            ulNode.appendChild(liClass);
        }
        htmlNode.appendChild(ulNode);
    },
    initListeners: function () {
        if (Doctum.listenersRegistered) {
            // Quick exit, already registered
            return;
        }
        {% endverbatim -%}
        {% if project.versions|length > 1 %}
        {# Enable the version switcher #}
        var versionSwitcher = document.getElementById(\x27version-switcher\x27);
        if (versionSwitcher !== null) {
            var currentVersion = versionSwitcher.options[versionSwitcher.selectedIndex].dataset.version;
            versionSwitcher.addEventListener(\x27change\x27, function (event) {
                var targetVersion = event.target.options[event.target.selectedIndex].dataset.version;
                var candidateUrl = window.location.pathname.replace(currentVersion, targetVersion);
                // Check if the page exists before redirecting to it
                var testRequest = new XMLHttpRequest();
                testRequest.open(\x27HEAD\x27, candidateUrl, false);
                testRequest.send();
                if (testRequest.status < 200 || testRequest.status > 399) {
                    window.location = candidateUrl;
                } else {
                    // otherwise reroute to the home page of the new version
                    window.location = this.value;
                }
            });
        }
        {% endif %}
        {% verbatim -%}
        Doctum.listenersRegistered = true;
    },
    loadTree: function () {
        if (Doctum.treeLoaded) {
            // Quick exit, already registered
            return;
        }
        Doctum.rootPath = document.body.getAttribute(\x27data-root-path\x27);
        Doctum.buildTreeNode(Doctum.treeJson.tree, document.getElementById(\x27api-tree\x27), Doctum.treeJson.treeOpenLevel);

        // Toggle left-nav divs on click
        \$(\x27#api-tree .hd span\x27).on(\x27click\x27, function () {
            \$(this).parent().parent().toggleClass(\x27opened\x27);
        });

        // Expand the parent namespaces of the current page.
        var expected = \$(\x27body\x27).attr(\x27data-name\x27);

        if (expected) {
            // Open the currently selected node and its parents.
            var container = \$(\x27#api-tree\x27);
            var node = \$(\x27#api-tree li[data-name=\"\x27 + expected + \x27\"]\x27);
            // Node might not be found when simulating namespaces
            if (node.length > 0) {
                node.addClass(\x27active\x27).addClass(\x27opened\x27);
                node.parents(\x27li\x27).addClass(\x27opened\x27);
                var scrollPos = node.offset().top - container.offset().top + container.scrollTop();
                // Position the item nearer to the top of the screen.
                scrollPos -= 200;
                container.scrollTop(scrollPos);
            }
        }
        Doctum.treeLoaded = true;
    },
    pagePartiallyLoaded: function (event) {
        Doctum.initListeners();
        Doctum.loadTree();
        Doctum.loadAutoComplete();
    },
    pageFullyLoaded: function (event) {
        // it may not have received DOMContentLoaded event
        Doctum.initListeners();
        Doctum.loadTree();
        Doctum.loadAutoComplete();
        // Fire the event in the search page too
        if (typeof DoctumSearch === \x27object\x27) {
            DoctumSearch.pageFullyLoaded();
        }
    },
    loadAutoComplete: function () {
        if (Doctum.autoCompleteLoaded) {
            // Quick exit, already loaded
            return;
        }
        Doctum.autoCompleteDataUrl = document.body.getAttribute(\x27data-search-index-url\x27);
        Doctum.doctumSearchAutoComplete = document.getElementById(\x27doctum-search-auto-complete\x27);
        Doctum.doctumSearchAutoCompleteProgressBarContainer = document.getElementById(\x27search-progress-bar-container\x27);
        Doctum.doctumSearchAutoCompleteProgressBar = document.getElementById(\x27search-progress-bar\x27);
        if (Doctum.doctumSearchAutoComplete !== null) {
            // Wait for it to be loaded
            Doctum.doctumSearchAutoComplete.addEventListener(\x27init\x27, function (_) {
                Doctum.autoCompleteLoaded = true;
                Doctum.doctumSearchAutoComplete.addEventListener(\x27selection\x27, function (event) {
                    // Go to selection page
                    window.location = Doctum.rootPath + event.detail.selection.value.p;
                });
                Doctum.doctumSearchAutoComplete.addEventListener(\x27navigate\x27, function (event) {
                    // Set selection in text box
                    if (typeof event.detail.selection.value === \x27object\x27) {
                        Doctum.doctumSearchAutoComplete.value = event.detail.selection.value.n;
                    }
                });
                Doctum.doctumSearchAutoComplete.addEventListener(\x27results\x27, function (event) {
                    Doctum.markProgressFinished();
                });
            });
        }
        // Check if the lib is loaded
        if (typeof autoComplete === \x27function\x27) {
            Doctum.bootAutoComplete();
        }
    },
    markInProgress: function () {
            Doctum.doctumSearchAutoCompleteProgressBarContainer.className = \x27search-bar\x27;
            Doctum.doctumSearchAutoCompleteProgressBar.className = \x27progress-bar indeterminate\x27;
            if (typeof DoctumSearch === \x27object\x27 && DoctumSearch.pageFullyLoaded) {
                DoctumSearch.doctumSearchPageAutoCompleteProgressBarContainer.className = \x27search-bar\x27;
                DoctumSearch.doctumSearchPageAutoCompleteProgressBar.className = \x27progress-bar indeterminate\x27;
            }
    },
    markProgressFinished: function () {
        Doctum.doctumSearchAutoCompleteProgressBarContainer.className = \x27search-bar hidden\x27;
        Doctum.doctumSearchAutoCompleteProgressBar.className = \x27progress-bar\x27;
        if (typeof DoctumSearch === \x27object\x27 && DoctumSearch.pageFullyLoaded) {
            DoctumSearch.doctumSearchPageAutoCompleteProgressBarContainer.className = \x27search-bar hidden\x27;
            DoctumSearch.doctumSearchPageAutoCompleteProgressBar.className = \x27progress-bar\x27;
        }
    },
    makeProgess: function () {
        Doctum.makeProgressOnProgressBar(
            Doctum.doctumSearchAutoCompleteProgressBarPercent,
            Doctum.doctumSearchAutoCompleteProgressBar
        );
        if (typeof DoctumSearch === \x27object\x27 && DoctumSearch.pageFullyLoaded) {
            Doctum.makeProgressOnProgressBar(
                Doctum.doctumSearchAutoCompleteProgressBarPercent,
                DoctumSearch.doctumSearchPageAutoCompleteProgressBar
            );
        }
    },
    loadAutoCompleteData: function (query) {
        return new Promise(function (resolve, reject) {
            if (Doctum.autoCompleteData !== null) {
                resolve(Doctum.autoCompleteData);
                return;
            }
            Doctum.markInProgress();
            function reqListener() {
                Doctum.autoCompleteLoading = false;
                Doctum.autoCompleteData = JSON.parse(this.responseText).items;
                Doctum.markProgressFinished();

                setTimeout(function () {
                    resolve(Doctum.autoCompleteData);
                }, 50);// Let the UI render once before sending the results for processing. This gives time to the progress bar to hide
            }
            function reqError(err) {
                Doctum.autoCompleteLoading = false;
                Doctum.autoCompleteData = null;
                console.error(err);
                reject(err);
            }

            var oReq = new XMLHttpRequest();
            oReq.onload = reqListener;
            oReq.onerror = reqError;
            oReq.onprogress = function (pe) {
                if (pe.lengthComputable) {
                    Doctum.doctumSearchAutoCompleteProgressBarPercent = parseInt(pe.loaded / pe.total * 100, 10);
                    Doctum.makeProgess();
                }
            };
            oReq.onloadend = function (_) {
                Doctum.markProgressFinished();
            };
            oReq.open(\x27get\x27, Doctum.autoCompleteDataUrl, true);
            oReq.send();
        });
    },
    /**
     * Make some progress on a progress bar
     *
     * @param number percentage
     * @param HTMLElement progressBar
     * @return void
     */
    makeProgressOnProgressBar: function(percentage, progressBar) {
        progressBar.className = \x27progress-bar\x27;
        progressBar.style.width = percentage + \x27%\x27;
        progressBar.setAttribute(
            \x27aria-valuenow\x27, percentage
        );
    },
    searchEngine: function (query, record) {
        if (typeof query !== \x27string\x27) {
            return \x27\x27;
        }
        // replace all (mode = g) spaces and non breaking spaces (\\s) by pipes
        // g = global mode to mark also the second word searched
        // i = case insensitive
        // how this function works:
        // First: search if the query has the keywords in sequence
        // Second: replace the keywords by a mark and leave all the text in between non marked
        {% endverbatim -%}
        {#
            Case 1: search for \"net sample\"
            Data: net_sample
            Result <mark>net</mark>_<mark>sample</mark>
            Case 1: search for \"n t sa\"
            Data: net_sample, ample, glamples, notDateSa
            Result <mark>n</mark>e<mark>t</mark>_<mark>sa</mark>mple, <mark>n</mark>o<mark>t</mark>Da<mark>t</mark>e<mark>Sa</mark>
        #}
        {%- verbatim %}
        if (record.match(new RegExp(\x27(\x27 + query.replace(/\\s/g, \x27).*(\x27) + \x27)\x27, \x27gi\x27)) === null) {
            return \x27\x27;// Does not match
        }

        var replacedRecord = record.replace(new RegExp(\x27(\x27 + query.replace(/\\s/g, \x27|\x27) + \x27)\x27, \x27gi\x27), function (group) {
            return \x27<mark class=\"auto-complete-highlight\">\x27 + group + \x27</mark>\x27;
        });

        if (replacedRecord !== record) {
            return replacedRecord;// This should not happen but just in case there was no match done
        }

        return \x27\x27;
    },
    /**
     * Clean the search query
     *
     * @param string|null query
     * @return string
     */
    cleanSearchQuery: function (query) {
        if (typeof query !== \x27string\x27) {
            return \x27\x27;
        }
        // replace any chars that could lead to injecting code in our regex
        // remove start or end spaces
        // replace backslashes by an escaped version, use case in search: \\myRootFunction
        return query.replace(Doctum.querySearchSecurityRegex, \x27\x27).trim().replace(/\\\\/g, \x27\\\\\\\\\x27);
    },
    bootAutoComplete: function () {
        Doctum.autoCompleteJS = new autoComplete(
            {
                selector: \x27#doctum-search-auto-complete\x27,
                searchEngine: function (query, record) {
                    return Doctum.searchEngine(query, record);
                },
                submit: true,
                data: {
                    src: function (q) {
                        Doctum.markInProgress();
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
                    class: \x27auto-complete-dropdown-menu\x27,
                    destination: \x27#auto-complete-results\x27,
                    position: \x27afterbegin\x27,
                    maxResults: 500,
                    noResults: false,
                },
                resultItem: {
                    tag: \x27li\x27,
                    class: \x27auto-complete-result\x27,
                    highlight: \x27auto-complete-highlight\x27,
                    selected: \x27auto-complete-selected\x27
                },
            }
        );
    }
};


document.addEventListener(\x27DOMContentLoaded\x27, Doctum.pagePartiallyLoaded, false);
window.addEventListener(\x27load\x27, Doctum.pageFullyLoaded, false);
{% endverbatim -%}
", "doctum.js.twig", "C:\\Users\\hacin\\stubborn-shop\\vendor\\code-lts\\doctum\\src\\Resources\\themes\\default\\doctum.js.twig");
    }
}
