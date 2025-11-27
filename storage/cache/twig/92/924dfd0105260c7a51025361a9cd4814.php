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

/* profile/view.twig */
class __TwigTemplate_a90db8aa6ea1589e6162c150829c0118 extends Template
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
        yield "My Profile - ";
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
    <h1>My Profile</h1>
    <div class=\"header-actions\">
        <a href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile/edit"), "html", null, true);
        yield "\" class=\"btn btn-primary\">Edit Profile</a>
        <a href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile/change-password"), "html", null, true);
        yield "\" class=\"btn btn-secondary\">Change Password</a>
    </div>
</div>

<div class=\"profile-container\">
    <div class=\"card\">
        <h2>Personal Information</h2>
        <div class=\"profile-info\">
            <div class=\"info-item\">
                <label>Full Name:</label>
                <p>";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getFullName", [], "method", false, false, false, 20));
        yield "</p>
            </div>

            <div class=\"info-item\">
                <label>Email:</label>
                <p>";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getEmail", [], "method", false, false, false, 25));
        yield "</p>
            </div>

            <div class=\"info-item\">
                <label>Phone:</label>
                <p>
                    ";
        // line 31
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getPhone", [], "method", false, false, false, 31)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 32
            yield "                        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getPhone", [], "method", false, false, false, 32));
            yield "
                    ";
        } else {
            // line 34
            yield "                        <em>Not provided</em>
                    ";
        }
        // line 36
        yield "                </p>
            </div>

            <div class=\"info-item\">
                <label>Role:</label>
                <p>";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getRole", [], "method", false, false, false, 41)));
        yield "</p>
            </div>

            <div class=\"info-item\">
                <label>Account Status:</label>
                <p>
                    ";
        // line 47
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getStatus", [], "method", false, false, false, 47) == "active")) {
            // line 48
            yield "                        <span class=\"badge badge-success\">Active</span>
                    ";
        } else {
            // line 50
            yield "                        <span class=\"badge badge-secondary\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getStatus", [], "method", false, false, false, 50)));
            yield "</span>
                    ";
        }
        // line 52
        yield "                </p>
            </div>

            <div class=\"info-item\">
                <label>Member Since:</label>
                <p>";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_date')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getCreatedAt", [], "method", false, false, false, 57), "M d, Y"), "html", null, true);
        yield "</p>
            </div>
        </div>
    </div>

    ";
        // line 62
        if (((($context["role"] ?? null) == "driver") && ($context["driver"] ?? null))) {
            // line 63
            yield "    <div class=\"card\">
        <h2>Vehicle Information</h2>
        <div class=\"profile-info\">
            <div class=\"info-item\">
                <label>Vehicle Type:</label>
                <p>";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehicleType", [], "method", false, false, false, 68));
            yield "</p>
            </div>

            <div class=\"info-item\">
                <label>Vehicle Plate:</label>
                <p>";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getVehiclePlate", [], "method", false, false, false, 73));
            yield "</p>
            </div>

            <div class=\"info-item\">
                <label>License Number:</label>
                <p>";
            // line 78
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getLicenseNumber", [], "method", false, false, false, 78));
            yield "</p>
            </div>

            <div class=\"info-item\">
                <label>Availability Status:</label>
                <p>
                    ";
            // line 84
            $context["badge"] = CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getAvailabilityBadge", [], "method", false, false, false, 84);
            // line 85
            yield "                    <span class=\"badge ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["badge"] ?? null), "class", [], "any", false, false, false, 85), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["badge"] ?? null), "label", [], "any", false, false, false, 85), "html", null, true);
            yield "</span>
                </p>
            </div>

            <div class=\"info-item\">
                <label>Total Deliveries:</label>
                <p>";
            // line 91
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["driver"] ?? null), "getTotalDeliveries", [], "method", false, false, false, 91), "html", null, true);
            yield "</p>
            </div>
        </div>
    </div>
    ";
        }
        // line 96
        yield "
    <div class=\"card\">
        <h2>Quick Actions</h2>
        <div class=\"quick-links\">
            <a href=\"";
        // line 100
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dashboard"), "html", null, true);
        yield "\" class=\"quick-link-item\">
                <strong>Dashboard</strong>
                <span>Back to your dashboard</span>
            </a>
            <a href=\"";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile/edit"), "html", null, true);
        yield "\" class=\"quick-link-item\">
                <strong>Edit Profile</strong>
                <span>Update your personal information</span>
            </a>
            <a href=\"";
        // line 108
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("profile/change-password"), "html", null, true);
        yield "\" class=\"quick-link-item\">
                <strong>Change Password</strong>
                <span>Update your account password</span>
            </a>
        </div>
    </div>
</div>
";
        yield from [];
    }

    // line 117
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 118
        yield "<style>
.profile-container {
    max-width: 800px;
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

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.profile-info {
    margin-top: 20px;
}

.info-item {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.info-item p {
    margin: 0;
    color: #333;
    font-size: 16px;
}

.info-item em {
    color: #999;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.quick-links {
    display: grid;
    gap: 15px;
}

.quick-link-item {
    display: block;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 4px;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
    border: 1px solid #e0e0e0;
}

.quick-link-item:hover {
    background: #e9ecef;
}

.quick-link-item strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
    font-size: 16px;
}

.quick-link-item span {
    display: block;
    color: #666;
    font-size: 14px;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #333;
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

    .header-actions {
        flex-direction: column;
        width: 100%;
    }

    .header-actions .btn {
        width: 100%;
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
        return "profile/view.twig";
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
        return array (  262 => 118,  255 => 117,  242 => 108,  235 => 104,  228 => 100,  222 => 96,  214 => 91,  202 => 85,  200 => 84,  191 => 78,  183 => 73,  175 => 68,  168 => 63,  166 => 62,  158 => 57,  151 => 52,  145 => 50,  141 => 48,  139 => 47,  130 => 41,  123 => 36,  119 => 34,  113 => 32,  111 => 31,  102 => 25,  94 => 20,  81 => 10,  77 => 9,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}My Profile - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>My Profile</h1>
    <div class=\"header-actions\">
        <a href=\"{{ url('profile/edit') }}\" class=\"btn btn-primary\">Edit Profile</a>
        <a href=\"{{ url('profile/change-password') }}\" class=\"btn btn-secondary\">Change Password</a>
    </div>
</div>

<div class=\"profile-container\">
    <div class=\"card\">
        <h2>Personal Information</h2>
        <div class=\"profile-info\">
            <div class=\"info-item\">
                <label>Full Name:</label>
                <p>{{ user.getFullName()|e }}</p>
            </div>

            <div class=\"info-item\">
                <label>Email:</label>
                <p>{{ user.getEmail()|e }}</p>
            </div>

            <div class=\"info-item\">
                <label>Phone:</label>
                <p>
                    {% if user.getPhone() %}
                        {{ user.getPhone()|e }}
                    {% else %}
                        <em>Not provided</em>
                    {% endif %}
                </p>
            </div>

            <div class=\"info-item\">
                <label>Role:</label>
                <p>{{ user.getRole()|capitalize|e }}</p>
            </div>

            <div class=\"info-item\">
                <label>Account Status:</label>
                <p>
                    {% if user.getStatus() == 'active' %}
                        <span class=\"badge badge-success\">Active</span>
                    {% else %}
                        <span class=\"badge badge-secondary\">{{ user.getStatus()|capitalize|e }}</span>
                    {% endif %}
                </p>
            </div>

            <div class=\"info-item\">
                <label>Member Since:</label>
                <p>{{ user.getCreatedAt()|format_date('M d, Y') }}</p>
            </div>
        </div>
    </div>

    {% if role == 'driver' and driver %}
    <div class=\"card\">
        <h2>Vehicle Information</h2>
        <div class=\"profile-info\">
            <div class=\"info-item\">
                <label>Vehicle Type:</label>
                <p>{{ driver.getVehicleType()|e }}</p>
            </div>

            <div class=\"info-item\">
                <label>Vehicle Plate:</label>
                <p>{{ driver.getVehiclePlate()|e }}</p>
            </div>

            <div class=\"info-item\">
                <label>License Number:</label>
                <p>{{ driver.getLicenseNumber()|e }}</p>
            </div>

            <div class=\"info-item\">
                <label>Availability Status:</label>
                <p>
                    {% set badge = driver.getAvailabilityBadge() %}
                    <span class=\"badge {{ badge.class }}\">{{ badge.label }}</span>
                </p>
            </div>

            <div class=\"info-item\">
                <label>Total Deliveries:</label>
                <p>{{ driver.getTotalDeliveries() }}</p>
            </div>
        </div>
    </div>
    {% endif %}

    <div class=\"card\">
        <h2>Quick Actions</h2>
        <div class=\"quick-links\">
            <a href=\"{{ url('dashboard') }}\" class=\"quick-link-item\">
                <strong>Dashboard</strong>
                <span>Back to your dashboard</span>
            </a>
            <a href=\"{{ url('profile/edit') }}\" class=\"quick-link-item\">
                <strong>Edit Profile</strong>
                <span>Update your personal information</span>
            </a>
            <a href=\"{{ url('profile/change-password') }}\" class=\"quick-link-item\">
                <strong>Change Password</strong>
                <span>Update your account password</span>
            </a>
        </div>
    </div>
</div>
{% endblock %}

{% block stylesheets %}
<style>
.profile-container {
    max-width: 800px;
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

.header-actions {
    display: flex;
    gap: 10px;
}

.card {
    background: white;
    border-radius: 8px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.profile-info {
    margin-top: 20px;
}

.info-item {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item label {
    display: block;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    font-size: 14px;
}

.info-item p {
    margin: 0;
    color: #333;
    font-size: 16px;
}

.info-item em {
    color: #999;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
}

.quick-links {
    display: grid;
    gap: 15px;
}

.quick-link-item {
    display: block;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 4px;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
    border: 1px solid #e0e0e0;
}

.quick-link-item:hover {
    background: #e9ecef;
}

.quick-link-item strong {
    display: block;
    color: #333;
    margin-bottom: 5px;
    font-size: 16px;
}

.quick-link-item span {
    display: block;
    color: #666;
    font-size: 14px;
}

.badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #333;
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

    .header-actions {
        flex-direction: column;
        width: 100%;
    }

    .header-actions .btn {
        width: 100%;
    }
}
</style>
{% endblock %}
", "profile/view.twig", "C:\\wamp64\\www\\dms\\src\\Views\\profile\\view.twig");
    }
}
