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

/* profile/change-password.twig */
class __TwigTemplate_5ce1599f191b3d1c1c0139523e85c8d8 extends Template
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
            'stylesheets' => [$this, 'block_stylesheets'],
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
        yield "Change Password - ";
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
        yield "<div class=\"page-header\">
    <h1>Change Password</h1>
    <a href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Back to Profile</a>
</div>

<div class=\"profile-container\">
    <div class=\"card\">
        <h2>Update Your Password</h2>
        <p class=\"help-text\">Choose a strong password to keep your account secure.</p>

        <form method=\"POST\" action=\"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile/change-password"), "html", null, true);
        yield "\">
            <div class=\"form-group\">
                <label for=\"current_password\">Current Password *</label>
                <input
                    type=\"password\"
                    id=\"current_password\"
                    name=\"current_password\"
                    placeholder=\"Enter your current password\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"new_password\">New Password *</label>
                <input
                    type=\"password\"
                    id=\"new_password\"
                    name=\"new_password\"
                    placeholder=\"Enter new password (min. 8 characters)\"
                    minlength=\"8\"
                    required
                >
                <small>Minimum 8 characters</small>
            </div>

            <div class=\"form-group\">
                <label for=\"confirm_password\">Confirm New Password *</label>
                <input
                    type=\"password\"
                    id=\"confirm_password\"
                    name=\"confirm_password\"
                    placeholder=\"Confirm new password\"
                    minlength=\"8\"
                    required
                >
            </div>

            <div class=\"form-actions\">
                <button type=\"submit\" class=\"btn btn-primary\">Change Password</button>
                <a href=\"";
        // line 55
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Cancel</a>
            </div>
        </form>
    </div>

    <div class=\"card\">
        <h3>Password Security Tips</h3>
        <ul class=\"security-tips\">
            <li>Use at least 8 characters</li>
            <li>Include uppercase and lowercase letters</li>
            <li>Add numbers and special characters</li>
            <li>Avoid common words or personal information</li>
            <li>Don't reuse passwords from other accounts</li>
        </ul>
    </div>
</div>
";
        yield from [];
    }

    // line 73
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 74
        yield "<style>
.profile-container {
    max-width: 600px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2, .card h3 {
    margin-top: 0;
    margin-bottom: 15px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.help-text {
    color: #666;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.form-group small {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 13px;
}

.form-actions {
    margin-top: 30px;
    display: flex;
    gap: 10px;
}

.security-tips {
    margin: 15px 0;
    padding-left: 20px;
}

.security-tips li {
    margin-bottom: 8px;
    color: #555;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "profile/change-password.twig";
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
        return array (  158 => 74,  151 => 73,  129 => 55,  87 => 16,  76 => 8,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Change Password - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Change Password</h1>
    <a href=\"{{ url('profile') }}\" class=\"btn btn-secondary\">Back to Profile</a>
</div>

<div class=\"profile-container\">
    <div class=\"card\">
        <h2>Update Your Password</h2>
        <p class=\"help-text\">Choose a strong password to keep your account secure.</p>

        <form method=\"POST\" action=\"{{ url('profile/change-password') }}\">
            <div class=\"form-group\">
                <label for=\"current_password\">Current Password *</label>
                <input
                    type=\"password\"
                    id=\"current_password\"
                    name=\"current_password\"
                    placeholder=\"Enter your current password\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"new_password\">New Password *</label>
                <input
                    type=\"password\"
                    id=\"new_password\"
                    name=\"new_password\"
                    placeholder=\"Enter new password (min. 8 characters)\"
                    minlength=\"8\"
                    required
                >
                <small>Minimum 8 characters</small>
            </div>

            <div class=\"form-group\">
                <label for=\"confirm_password\">Confirm New Password *</label>
                <input
                    type=\"password\"
                    id=\"confirm_password\"
                    name=\"confirm_password\"
                    placeholder=\"Confirm new password\"
                    minlength=\"8\"
                    required
                >
            </div>

            <div class=\"form-actions\">
                <button type=\"submit\" class=\"btn btn-primary\">Change Password</button>
                <a href=\"{{ url('profile') }}\" class=\"btn btn-secondary\">Cancel</a>
            </div>
        </form>
    </div>

    <div class=\"card\">
        <h3>Password Security Tips</h3>
        <ul class=\"security-tips\">
            <li>Use at least 8 characters</li>
            <li>Include uppercase and lowercase letters</li>
            <li>Add numbers and special characters</li>
            <li>Avoid common words or personal information</li>
            <li>Don't reuse passwords from other accounts</li>
        </ul>
    </div>
</div>
{% endblock %}

{% block stylesheets %}
<style>
.profile-container {
    max-width: 600px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0;
    font-size: 28px;
    color: #333;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2, .card h3 {
    margin-top: 0;
    margin-bottom: 15px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.help-text {
    color: #666;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.form-group small {
    display: block;
    margin-top: 5px;
    color: #666;
    font-size: 13px;
}

.form-actions {
    margin-top: 30px;
    display: flex;
    gap: 10px;
}

.security-tips {
    margin: 15px 0;
    padding-left: 20px;
}

.security-tips li {
    margin-bottom: 8px;
    color: #555;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}
</style>
{% endblock %}
", "profile/change-password.twig", "C:\\wamp64\\www\\dms\\src\\Views\\profile\\change-password.twig");
    }
}
