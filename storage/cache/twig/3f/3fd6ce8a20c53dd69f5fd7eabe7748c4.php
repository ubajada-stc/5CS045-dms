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

/* layouts/base.twig */
class __TwigTemplate_6e40e0b4f49de1eeff464891741e022d extends Template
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
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'content' => [$this, 'block_content'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>

    ";
        // line 9
        yield "    <link rel=\"stylesheet\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('asset')->getCallable()("css/output.css"), "html", null, true);
        yield "\">

    ";
        // line 12
        yield "    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap\" rel=\"stylesheet\">

    ";
        // line 16
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 17
        yield "</head>
<body class=\"bg-gray-50 min-h-screen flex flex-col\">
    ";
        // line 19
        yield from $this->load("partials/header.twig", 19)->unwrap()->yield($context);
        // line 20
        yield "
    <main class=\"flex-1 container mx-auto px-4 py-6 max-w-7xl\">
        ";
        // line 22
        yield from $this->load("partials/flash-messages.twig", 22)->unwrap()->yield($context);
        // line 23
        yield "
        ";
        // line 24
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 25
        yield "    </main>

    ";
        // line 27
        yield from $this->load("partials/footer.twig", 27)->unwrap()->yield($context);
        // line 28
        yield "
    <script src=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('asset')->getCallable()("js/main.js"), "html", null, true);
        yield "\"></script>
    ";
        // line 30
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 31
        yield "</body>
</html>
";
        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["app_name"] ?? null), "html", null, true);
        yield " - Delivery Management System";
        yield from [];
    }

    // line 16
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 24
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 30
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "layouts/base.twig";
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
        return array (  143 => 30,  133 => 24,  123 => 16,  111 => 6,  104 => 31,  102 => 30,  98 => 29,  95 => 28,  93 => 27,  89 => 25,  87 => 24,  84 => 23,  82 => 22,  78 => 20,  76 => 19,  72 => 17,  70 => 16,  64 => 12,  58 => 9,  53 => 6,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>{% block title %}{{ app_name }} - Delivery Management System{% endblock %}</title>

    {# Tailwind CSS #}
    <link rel=\"stylesheet\" href=\"{{ asset('css/output.css') }}\">

    {# Google Fonts - Inter #}
    <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">
    <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>
    <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap\" rel=\"stylesheet\">

    {% block stylesheets %}{% endblock %}
</head>
<body class=\"bg-gray-50 min-h-screen flex flex-col\">
    {% include 'partials/header.twig' %}

    <main class=\"flex-1 container mx-auto px-4 py-6 max-w-7xl\">
        {% include 'partials/flash-messages.twig' %}

        {% block content %}{% endblock %}
    </main>

    {% include 'partials/footer.twig' %}

    <script src=\"{{ asset('js/main.js') }}\"></script>
    {% block javascripts %}{% endblock %}
</body>
</html>
", "layouts/base.twig", "C:\\wamp64\\www\\dms\\src\\Views\\layouts\\base.twig");
    }
}
