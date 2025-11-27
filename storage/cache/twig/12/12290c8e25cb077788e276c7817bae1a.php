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

/* auth/login.twig */
class __TwigTemplate_25c7f29c4f40dd7e765005233ad77453 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "layouts/base.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layouts/base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Login - ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["app_name"] ?? null), "html", null, true);
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "<div class=\"min-h-[calc(100vh-200px)] flex items-center justify-center py-12 px-4\">
    <div class=\"max-w-md w-full\">
        <div class=\"text-center mb-8\">
            <h1 class=\"text-3xl font-bold text-gray-900 mb-2\">Welcome Back</h1>
            <p class=\"text-gray-600\">Sign in to your account to continue</p>
        </div>

        <div class=\"bg-white rounded-lg shadow-md p-8\">
            <form method=\"POST\" action=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("login"), "html", null, true);
        yield "\">
                <div class=\"mb-5\">
                    <label for=\"email\" class=\"block font-semibold mb-2 text-gray-800\">Email Address</label>
                    <input
                        type=\"email\"
                        id=\"email\"
                        name=\"email\"
                        class=\"form-control\"
                        required
                        autofocus
                        placeholder=\"Enter your email\"
                    >
                </div>

                <div class=\"mb-5\">
                    <label for=\"password\" class=\"block font-semibold mb-2 text-gray-800\">Password</label>
                    <input
                        type=\"password\"
                        id=\"password\"
                        name=\"password\"
                        class=\"form-control\"
                        required
                        placeholder=\"Enter your password\"
                    >
                </div>

                <div class=\"mb-5\">
                    <div class=\"g-recaptcha\" data-sitekey=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('env')->getCallable()("RECAPTCHA_SITE_KEY"), "html", null, true);
        yield "\"></div>
                </div>

                <button type=\"submit\" class=\"btn btn-primary w-full\">
                    Sign In
                </button>
            </form>

            <div class=\"mt-6 text-center\">
                <p class=\"text-gray-600\">
                    Don't have an account?
                    <a href=\"";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("register"), "html", null, true);
        yield "\" class=\"text-primary-500 font-semibold hover:text-primary-600\">Register here</a>
                </p>
                <p class=\"mt-2\">
                    <a href=\"";
        // line 55
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("/"), "html", null, true);
        yield "\" class=\"text-gray-500 hover:text-gray-700\">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</div>
";
        yield from [];
    }

    // line 63
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 64
        yield "<script src=\"https://www.google.com/recaptcha/api.js\" async defer></script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "auth/login.twig";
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
        return array (  151 => 64,  144 => 63,  132 => 55,  126 => 52,  112 => 41,  82 => 14,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Login - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"min-h-[calc(100vh-200px)] flex items-center justify-center py-12 px-4\">
    <div class=\"max-w-md w-full\">
        <div class=\"text-center mb-8\">
            <h1 class=\"text-3xl font-bold text-gray-900 mb-2\">Welcome Back</h1>
            <p class=\"text-gray-600\">Sign in to your account to continue</p>
        </div>

        <div class=\"bg-white rounded-lg shadow-md p-8\">
            <form method=\"POST\" action=\"{{ url('login') }}\">
                <div class=\"mb-5\">
                    <label for=\"email\" class=\"block font-semibold mb-2 text-gray-800\">Email Address</label>
                    <input
                        type=\"email\"
                        id=\"email\"
                        name=\"email\"
                        class=\"form-control\"
                        required
                        autofocus
                        placeholder=\"Enter your email\"
                    >
                </div>

                <div class=\"mb-5\">
                    <label for=\"password\" class=\"block font-semibold mb-2 text-gray-800\">Password</label>
                    <input
                        type=\"password\"
                        id=\"password\"
                        name=\"password\"
                        class=\"form-control\"
                        required
                        placeholder=\"Enter your password\"
                    >
                </div>

                <div class=\"mb-5\">
                    <div class=\"g-recaptcha\" data-sitekey=\"{{ env('RECAPTCHA_SITE_KEY') }}\"></div>
                </div>

                <button type=\"submit\" class=\"btn btn-primary w-full\">
                    Sign In
                </button>
            </form>

            <div class=\"mt-6 text-center\">
                <p class=\"text-gray-600\">
                    Don't have an account?
                    <a href=\"{{ url('register') }}\" class=\"text-primary-500 font-semibold hover:text-primary-600\">Register here</a>
                </p>
                <p class=\"mt-2\">
                    <a href=\"{{ url('/') }}\" class=\"text-gray-500 hover:text-gray-700\">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</div>
{% endblock %}

{% block javascripts %}
<script src=\"https://www.google.com/recaptcha/api.js\" async defer></script>
{% endblock %}
", "auth/login.twig", "C:\\wamp64\\www\\dms\\src\\Views\\auth\\login.twig");
    }
}
