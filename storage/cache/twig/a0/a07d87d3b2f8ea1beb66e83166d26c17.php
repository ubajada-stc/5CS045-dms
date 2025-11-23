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

/* dispatcher/drivers/list.twig */
class __TwigTemplate_b0e23c506a2e7be4bbcc4bbfa6e64b5c extends Template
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
        yield "Drivers - ";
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
        yield "<!-- ✅ RENDERED WITH TWIG -->
<div class=\"page-header\">
    <h1>Drivers</h1>
    <a href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers/create"), "html", null, true);
        yield "\" class=\"btn btn-primary\">Add New Driver</a>
</div>

<div class=\"card\">
    ";
        // line 13
        if (Twig\Extension\CoreExtension::testEmpty(($context["drivers"] ?? null))) {
            // line 14
            yield "        <div class=\"empty-state\">
            <p>No drivers found.</p>
            <a href=\"";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/drivers/create"), "html", null, true);
            yield "\" class=\"btn btn-primary\">Add First Driver</a>
        </div>
    ";
        } else {
            // line 19
            yield "        <div class=\"table-responsive\">
            <table class=\"data-table\">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Deliveries</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ";
            // line 33
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["drivers"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["driver"]) {
                // line 34
                yield "                        <tr>
                            <td>
                                <strong>";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getFullName", [], "method", false, false, false, 36));
                yield "</strong>
                            </td>
                            <td>";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getEmail", [], "method", false, false, false, 38));
                yield "</td>
                            <td>";
                // line 39
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getPhone", [], "method", false, false, false, 39)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getPhone", [], "method", false, false, false, 39))) : ("-"));
                yield "</td>
                            <td>
                                ";
                // line 41
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehicleType", [], "method", false, false, false, 41)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehicleType", [], "method", false, false, false, 41), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape("Not set")));
                yield "
                                ";
                // line 42
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehiclePlate", [], "method", false, false, false, 42)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 43
                    yield "                                    <br><small class=\"text-muted\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getVehiclePlate", [], "method", false, false, false, 43));
                    yield "</small>
                                ";
                }
                // line 45
                yield "                            </td>
                            <td>
                                ";
                // line 47
                $context["badge"] = CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getAvailabilityBadge", [], "method", false, false, false, 47);
                // line 48
                yield "                                <span class=\"badge ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["badge"] ?? null), "class", [], "any", false, false, false, 48), "html", null, true);
                yield "\">
                                    ";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["badge"] ?? null), "label", [], "any", false, false, false, 49), "html", null, true);
                yield "
                                </span>
                            </td>
                            <td>
                                ";
                // line 53
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getTotalDeliveries", [], "method", false, false, false, 53), "html", null, true);
                yield "
                            </td>
                            <td class=\"actions\">
                                <a href=\"";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/drivers/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getUserGuid", [], "method", false, false, false, 56))), "html", null, true);
                yield "\" class=\"btn btn-sm btn-secondary\">View</a>
                                <a href=\"";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/drivers/edit/" . CoreExtension::getAttribute($this->env, $this->source, $context["driver"], "getUserGuid", [], "method", false, false, false, 57))), "html", null, true);
                yield "\" class=\"btn btn-sm btn-primary\">Edit</a>
                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['driver'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 61
            yield "                </tbody>
            </table>
        </div>
    ";
        }
        // line 65
        yield "</div>
";
        yield from [];
    }

    // line 68
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 69
        yield "<style>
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

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state p {
    color: #666;
    font-size: 18px;
    margin-bottom: 20px;
}

.table-responsive {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.data-table th,
.data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

.data-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

.data-table td.actions {
    white-space: nowrap;
}

.data-table td.actions .btn {
    margin-right: 5px;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.text-muted {
    color: #6c757d;
    font-size: 11px;
}

.btn {
    display: inline-block;
    padding: 8px 16px;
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

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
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
        return "dispatcher/drivers/list.twig";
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
        return array (  203 => 69,  196 => 68,  190 => 65,  184 => 61,  174 => 57,  170 => 56,  164 => 53,  157 => 49,  152 => 48,  150 => 47,  146 => 45,  140 => 43,  138 => 42,  134 => 41,  129 => 39,  125 => 38,  120 => 36,  116 => 34,  112 => 33,  96 => 19,  90 => 16,  86 => 14,  84 => 13,  77 => 9,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Drivers - {{ app_name }}{% endblock %}

{% block content %}
<!-- ✅ RENDERED WITH TWIG -->
<div class=\"page-header\">
    <h1>Drivers</h1>
    <a href=\"{{ url('dispatcher/drivers/create') }}\" class=\"btn btn-primary\">Add New Driver</a>
</div>

<div class=\"card\">
    {% if drivers is empty %}
        <div class=\"empty-state\">
            <p>No drivers found.</p>
            <a href=\"{{ url('dispatcher/drivers/create') }}\" class=\"btn btn-primary\">Add First Driver</a>
        </div>
    {% else %}
        <div class=\"table-responsive\">
            <table class=\"data-table\">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Deliveries</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {% for driver in drivers %}
                        <tr>
                            <td>
                                <strong>{{ driver.getFullName()|e }}</strong>
                            </td>
                            <td>{{ driver.getEmail()|e }}</td>
                            <td>{{ driver.getPhone() ? driver.getPhone()|e : '-' }}</td>
                            <td>
                                {{ driver.getVehicleType() ?: 'Not set'|e }}
                                {% if driver.getVehiclePlate() %}
                                    <br><small class=\"text-muted\">{{ driver.getVehiclePlate()|e }}</small>
                                {% endif %}
                            </td>
                            <td>
                                {% set badge = driver.getAvailabilityBadge() %}
                                <span class=\"badge {{ badge.class }}\">
                                    {{ badge.label }}
                                </span>
                            </td>
                            <td>
                                {{ driver.getTotalDeliveries() }}
                            </td>
                            <td class=\"actions\">
                                <a href=\"{{ url('dispatcher/drivers/view/' ~ driver.getUserGuid()) }}\" class=\"btn btn-sm btn-secondary\">View</a>
                                <a href=\"{{ url('dispatcher/drivers/edit/' ~ driver.getUserGuid()) }}\" class=\"btn btn-sm btn-primary\">Edit</a>
                            </td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    {% endif %}
</div>
{% endblock %}

{% block stylesheets %}
<style>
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

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state p {
    color: #666;
    font-size: 18px;
    margin-bottom: 20px;
}

.table-responsive {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.data-table th,
.data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

.data-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

.data-table td.actions {
    white-space: nowrap;
}

.data-table td.actions .btn {
    margin-right: 5px;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-success {
    background-color: #28a745;
    color: white;
}

.badge-warning {
    background-color: #ffc107;
    color: #000;
}

.badge-secondary {
    background-color: #6c757d;
    color: white;
}

.text-muted {
    color: #6c757d;
    font-size: 11px;
}

.btn {
    display: inline-block;
    padding: 8px 16px;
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

.btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}
</style>
{% endblock %}
", "dispatcher/drivers/list.twig", "C:\\wamp64\\www\\dms\\src\\Views\\dispatcher\\drivers\\list.twig");
    }
}
