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

/* dispatcher/customers/list.twig */
class __TwigTemplate_be8c82a02930112141965f776ebd289a extends Template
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
        yield "Customers - ";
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
    <h1>Customers</h1>
    <a href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/customers/create"), "html", null, true);
        yield "\" class=\"btn btn-primary\">Add New Customer</a>
</div>

<div class=\"card\">
    ";
        // line 12
        if (Twig\Extension\CoreExtension::testEmpty(($context["customers"] ?? null))) {
            // line 13
            yield "        <div class=\"empty-state\">
            <p>No customers found.</p>
            <a href=\"";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()("dispatcher/customers/create"), "html", null, true);
            yield "\" class=\"btn btn-primary\">Add First Customer</a>
        </div>
    ";
        } else {
            // line 18
            yield "        <div class=\"table-responsive\">
            <table class=\"data-table\">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ";
            // line 31
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["customers"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["customer"]) {
                // line 32
                yield "                        <tr>
                            <td>
                                <strong>";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getFullName", [], "method", false, false, false, 34));
                yield "</strong>
                            </td>
                            <td>";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getEmail", [], "method", false, false, false, 36));
                yield "</td>
                            <td>";
                // line 37
                yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getPhone", [], "method", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getPhone", [], "method", false, false, false, 37))) : ("-"));
                yield "</td>
                            <td>
                                ";
                // line 39
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getStatus", [], "method", false, false, false, 39) == "active")) {
                    // line 40
                    yield "                                    <span class=\"badge badge-success\">Active</span>
                                ";
                } else {
                    // line 42
                    yield "                                    <span class=\"badge badge-secondary\">Inactive</span>
                                ";
                }
                // line 44
                yield "                            </td>
                            <td>
                                ";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFilter('format_date')->getCallable()(CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getCreatedAt", [], "method", false, false, false, 46), "M d, Y"), "html", null, true);
                yield "
                            </td>
                            <td class=\"actions\">
                                <a href=\"";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/customers/view/" . CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getGuid", [], "method", false, false, false, 49))), "html", null, true);
                yield "\" class=\"btn btn-secondary btn-sm\">View</a>
                                <a href=\"";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getFunction('url')->getCallable()(("dispatcher/customers/edit/" . CoreExtension::getAttribute($this->env, $this->source, $context["customer"], "getGuid", [], "method", false, false, false, 50))), "html", null, true);
                yield "\" class=\"btn btn-primary btn-sm\">Edit</a>
                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['customer'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 54
            yield "                </tbody>
            </table>
        </div>
    ";
        }
        // line 58
        yield "</div>
";
        yield from [];
    }

    // line 61
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 62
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

.badge-secondary {
    background-color: #6c757d;
    color: white;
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
        return "dispatcher/customers/list.twig";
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
        return array (  185 => 62,  178 => 61,  172 => 58,  166 => 54,  156 => 50,  152 => 49,  146 => 46,  142 => 44,  138 => 42,  134 => 40,  132 => 39,  127 => 37,  123 => 36,  118 => 34,  114 => 32,  110 => 31,  95 => 18,  89 => 15,  85 => 13,  83 => 12,  76 => 8,  72 => 6,  65 => 5,  53 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'layouts/base.twig' %}

{% block title %}Customers - {{ app_name }}{% endblock %}

{% block content %}
<div class=\"page-header\">
    <h1>Customers</h1>
    <a href=\"{{ url('dispatcher/customers/create') }}\" class=\"btn btn-primary\">Add New Customer</a>
</div>

<div class=\"card\">
    {% if customers is empty %}
        <div class=\"empty-state\">
            <p>No customers found.</p>
            <a href=\"{{ url('dispatcher/customers/create') }}\" class=\"btn btn-primary\">Add First Customer</a>
        </div>
    {% else %}
        <div class=\"table-responsive\">
            <table class=\"data-table\">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {% for customer in customers %}
                        <tr>
                            <td>
                                <strong>{{ customer.getFullName()|e }}</strong>
                            </td>
                            <td>{{ customer.getEmail()|e }}</td>
                            <td>{{ customer.getPhone() ? customer.getPhone()|e : '-' }}</td>
                            <td>
                                {% if customer.getStatus() == 'active' %}
                                    <span class=\"badge badge-success\">Active</span>
                                {% else %}
                                    <span class=\"badge badge-secondary\">Inactive</span>
                                {% endif %}
                            </td>
                            <td>
                                {{ customer.getCreatedAt()|format_date('M d, Y') }}
                            </td>
                            <td class=\"actions\">
                                <a href=\"{{ url('dispatcher/customers/view/' ~ customer.getGuid()) }}\" class=\"btn btn-secondary btn-sm\">View</a>
                                <a href=\"{{ url('dispatcher/customers/edit/' ~ customer.getGuid()) }}\" class=\"btn btn-primary btn-sm\">Edit</a>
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

.badge-secondary {
    background-color: #6c757d;
    color: white;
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
", "dispatcher/customers/list.twig", "C:\\wamp64\\www\\dms\\src\\Views\\dispatcher\\customers\\list.twig");
    }
}
