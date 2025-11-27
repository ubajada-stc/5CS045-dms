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

/* profile/edit.twig */
class __TwigTemplate_7f2f9b104995ac835f64a9776cfd48cc extends Template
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
        yield "Edit Profile - ";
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
    <h1>Edit Profile</h1>
    <a href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Back to Profile</a>
</div>

<div class=\"profile-container\">
    <div class=\"card\">
        <h2>Update Your Information</h2>
        <form method=\"POST\" action=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile/edit"), "html", null, true);
        yield "\">
            <div class=\"form-group\">
                <label for=\"full_name\">Full Name *</label>
                <input
                    type=\"text\"
                    id=\"full_name\"
                    name=\"full_name\"
                    placeholder=\"Enter your full name\"
                    value=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "full_name", [], "any", true, true, false, 22)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "full_name", [], "any", false, false, false, 22), CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getFullName", [], "method", false, false, false, 22))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getFullName", [], "method", false, false, false, 22))));
        yield "\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"email\">Email Address *</label>
                <input
                    type=\"email\"
                    id=\"email\"
                    name=\"email\"
                    placeholder=\"Enter your email\"
                    value=\"";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "email", [], "any", true, true, false, 34)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "email", [], "any", false, false, false, 34), CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getEmail", [], "method", false, false, false, 34))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getEmail", [], "method", false, false, false, 34))));
        yield "\"
                    required
                >
                <small>This will be your login email</small>
            </div>

            <div class=\"form-group\">
                <label for=\"phone\">Phone Number</label>
                <input
                    type=\"tel\"
                    id=\"phone\"
                    name=\"phone\"
                    placeholder=\"e.g., +1234567890\"
                    value=\"";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::default($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "phone", [], "any", true, true, false, 47)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "phone", [], "any", false, false, false, 47), CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getPhone", [], "method", false, false, false, 47))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getPhone", [], "method", false, false, false, 47)))), ""), "html", null, true);
        yield "\"
                >
                <small>Optional - for contact purposes</small>
            </div>

            ";
        // line 52
        if (((($context["role"] ?? null) == "driver") && ($context["driver"] ?? null))) {
            // line 53
            yield "            <h3 style=\"margin-top: 30px; margin-bottom: 20px; color: #333;\">Vehicle Information</h3>

            <div class=\"form-group\">
                <label for=\"vehicle_type\">Vehicle Type *</label>
                <input
                    type=\"text\"
                    id=\"vehicle_type\"
                    name=\"vehicle_type\"
                    placeholder=\"e.g., Van, Truck, Motorcycle\"
                    value=\"";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "vehicle_type", [], "any", true, true, false, 62)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "vehicle_type", [], "any", false, false, false, 62), CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehicleType", [], "method", false, false, false, 62))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehicleType", [], "method", false, false, false, 62))));
            yield "\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"vehicle_plate\">Vehicle Plate Number *</label>
                <input
                    type=\"text\"
                    id=\"vehicle_plate\"
                    name=\"vehicle_plate\"
                    placeholder=\"e.g., ABC-1234\"
                    value=\"";
            // line 74
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "vehicle_plate", [], "any", true, true, false, 74)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "vehicle_plate", [], "any", false, false, false, 74), CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehiclePlate", [], "method", false, false, false, 74))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehiclePlate", [], "method", false, false, false, 74))));
            yield "\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"license_number\">Driver License Number *</label>
                <input
                    type=\"text\"
                    id=\"license_number\"
                    name=\"license_number\"
                    placeholder=\"Enter your license number\"
                    value=\"";
            // line 86
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "license_number", [], "any", true, true, false, 86)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_post"] ?? null), "license_number", [], "any", false, false, false, 86), CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getLicenseNumber", [], "method", false, false, false, 86))) : (CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getLicenseNumber", [], "method", false, false, false, 86))));
            yield "\"
                    required
                >
            </div>
            ";
        }
        // line 91
        yield "
            <div class=\"form-actions\">
                <button type=\"submit\" class=\"btn btn-primary\">Save Changes</button>
                <a href=\"";
        // line 94
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Cancel</a>
            </div>
        </form>
    </div>
</div>
";
        yield from [];
    }

    // line 101
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 102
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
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

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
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
        return "profile/edit.twig";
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
        return array (  209 => 102,  202 => 101,  191 => 94,  186 => 91,  178 => 86,  163 => 74,  148 => 62,  137 => 53,  135 => 52,  127 => 47,  111 => 34,  96 => 22,  85 => 14,  76 => 8,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Edit Profile - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Edit Profile</h1>
    <a href=\"{{ url('profile') }}\" class=\"btn btn-secondary\">Back to Profile</a>
</div>

<div class=\"profile-container\">
    <div class=\"card\">
        <h2>Update Your Information</h2>
        <form method=\"POST\" action=\"{{ url('profile/edit') }}\">
            <div class=\"form-group\">
                <label for=\"full_name\">Full Name *</label>
                <input
                    type=\"text\"
                    id=\"full_name\"
                    name=\"full_name\"
                    placeholder=\"Enter your full name\"
                    value=\"{{ _post.full_name|default(user.getFullName())|e }}\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"email\">Email Address *</label>
                <input
                    type=\"email\"
                    id=\"email\"
                    name=\"email\"
                    placeholder=\"Enter your email\"
                    value=\"{{ _post.email|default(user.getEmail())|e }}\"
                    required
                >
                <small>This will be your login email</small>
            </div>

            <div class=\"form-group\">
                <label for=\"phone\">Phone Number</label>
                <input
                    type=\"tel\"
                    id=\"phone\"
                    name=\"phone\"
                    placeholder=\"e.g., +1234567890\"
                    value=\"{{ _post.phone|default(user.getPhone())|e|default('') }}\"
                >
                <small>Optional - for contact purposes</small>
            </div>

            {% if role == 'driver' and driver %}
            <h3 style=\"margin-top: 30px; margin-bottom: 20px; color: #333;\">Vehicle Information</h3>

            <div class=\"form-group\">
                <label for=\"vehicle_type\">Vehicle Type *</label>
                <input
                    type=\"text\"
                    id=\"vehicle_type\"
                    name=\"vehicle_type\"
                    placeholder=\"e.g., Van, Truck, Motorcycle\"
                    value=\"{{ _post.vehicle_type|default(driver.getVehicleType())|e }}\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"vehicle_plate\">Vehicle Plate Number *</label>
                <input
                    type=\"text\"
                    id=\"vehicle_plate\"
                    name=\"vehicle_plate\"
                    placeholder=\"e.g., ABC-1234\"
                    value=\"{{ _post.vehicle_plate|default(driver.getVehiclePlate())|e }}\"
                    required
                >
            </div>

            <div class=\"form-group\">
                <label for=\"license_number\">Driver License Number *</label>
                <input
                    type=\"text\"
                    id=\"license_number\"
                    name=\"license_number\"
                    placeholder=\"Enter your license number\"
                    value=\"{{ _post.license_number|default(driver.getLicenseNumber())|e }}\"
                    required
                >
            </div>
            {% endif %}

            <div class=\"form-actions\">
                <button type=\"submit\" class=\"btn btn-primary\">Save Changes</button>
                <a href=\"{{ url('profile') }}\" class=\"btn btn-secondary\">Cancel</a>
            </div>
        </form>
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
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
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

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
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
", "profile/edit.twig", "C:\\wamp64\\www\\dms\\src\\Views\\profile\\edit.twig");
    }
}
