<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* partials/header.twig */
class __TwigTemplate_1e3390b56024ac8c1dbda34fb9b7ab7e extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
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
        yield "<header class=\"bg-white shadow-md\">
    <div class=\"container mx-auto px-4 max-w-7xl\">
        <div class=\"flex items-center justify-between py-4\">
            <h1 class=\"text-2xl font-bold\">
                <a href=\"";
        // line 5
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("/"), "html", null, true);
        yield "\" class=\"text-primary-600 hover:text-primary-700 no-underline\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["app_name"] ?? null), "html", null, true);
        yield "</a>
            </h1>

            ";
        // line 8
        if (array_key_exists("current_user", $context)) {
            // line 9
            yield "                ";
            yield from $this->load("partials/nav.twig", 9)->unwrap()->yield($context);
            // line 10
            yield "            ";
        }
        // line 11
        yield "        </div>
    </div>
</header>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "partials/header.twig";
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
    public function getDebugInfo(): array
    {
        return array (  64 => 11,  61 => 10,  58 => 9,  56 => 8,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<header class=\"bg-white shadow-md\">
    <div class=\"container mx-auto px-4 max-w-7xl\">
        <div class=\"flex items-center justify-between py-4\">
            <h1 class=\"text-2xl font-bold\">
                <a href=\"{{ url('/') }}\" class=\"text-primary-600 hover:text-primary-700 no-underline\">{{ app_name }}</a>
            </h1>

            {% if current_user is defined %}
                {% include 'partials/nav.twig' %}
            {% endif %}
        </div>
    </div>
</header>
", "partials/header.twig", "C:\\wamp64\\www\\dms\\src\\Views\\partials\\header.twig");
    }
}
