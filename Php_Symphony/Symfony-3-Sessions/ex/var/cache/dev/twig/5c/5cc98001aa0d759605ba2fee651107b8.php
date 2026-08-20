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

/* router/home.html.twig */
class __TwigTemplate_5c1c24454820f3addfb663abc5aa5ab4 extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "router/home.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "HOME";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield from $this->load("barNav.html.twig", 6)->unwrap()->yield($context);
        // line 7
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 7, $this->source); })()), "flashes", ["ERROR"], "method", false, false, false, 7));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 8
            yield "    <div class=\"error-message\">
        <p style=\"color: red;\">";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</p>
    </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 12, $this->source); })()), "flashes", ["SUCCESS"], "method", false, false, false, 12));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 13
            yield "        <div class=\"success-message\">
            <p style=\"color: green;\">";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</p>
        </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 17
        yield "    <h1 style=\"text-align: center; margin-top: 50px; color: white;\">Welcome to the Home Page!</h1>
    ";
        // line 18
        if ((($tmp = (isset($context["id_connected_user"]) || array_key_exists("id_connected_user", $context) ? $context["id_connected_user"] : (function () { throw new RuntimeError('Variable "id_connected_user" does not exist.', 18, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 19
            yield "        ";
            yield from $this->load("user/userCard.html.twig", 19)->unwrap()->yield($context);
            // line 20
            yield "        <button class=\"add-post-button\">
            <a href=\"";
            // line 21
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_add_post_form");
            yield "\" style=\"color: white; text-decoration: none;\">Add Post</a>
        </button>
    ";
        } else {
            // line 24
            yield "        <div class = \"anonymous-welcome\">
            <p>Welcome, ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["anonymous_name"]) || array_key_exists("anonymous_name", $context) ? $context["anonymous_name"] : (function () { throw new RuntimeError('Variable "anonymous_name" does not exist.', 25, $this->source); })()), "html", null, true);
            yield "</p>
            <p>Last request: ";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["seconds_since_last_request"]) || array_key_exists("seconds_since_last_request", $context) ? $context["seconds_since_last_request"] : (function () { throw new RuntimeError('Variable "seconds_since_last_request" does not exist.', 26, $this->source); })()), "html", null, true);
            yield " seconds ago</p>
        </div>
    ";
        }
        // line 29
        yield "    <div class=\"posts-container\">
        <h2>Recent Posts</h2>
        ";
        // line 31
        yield from $this->load("posts/tablePosts.html.twig", 31)->unwrap()->yield($context);
        // line 32
        yield "    </div>
        
    
    
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "router/home.html.twig";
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
        return array (  155 => 32,  153 => 31,  149 => 29,  143 => 26,  139 => 25,  136 => 24,  130 => 21,  127 => 20,  124 => 19,  122 => 18,  119 => 17,  110 => 14,  107 => 13,  103 => 12,  94 => 9,  91 => 8,  87 => 7,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}HOME{% endblock %}

{% block body %}
{% include 'barNav.html.twig' %}
{% for message in app.flashes('ERROR') %}
    <div class=\"error-message\">
        <p style=\"color: red;\">{{ message }}</p>
    </div>
{% endfor %}
{% for message in app.flashes('SUCCESS') %}
        <div class=\"success-message\">
            <p style=\"color: green;\">{{ message }}</p>
        </div>
{% endfor %}
    <h1 style=\"text-align: center; margin-top: 50px; color: white;\">Welcome to the Home Page!</h1>
    {% if id_connected_user %}
        {% include 'user/userCard.html.twig' %}
        <button class=\"add-post-button\">
            <a href=\"{{ path('app_add_post_form') }}\" style=\"color: white; text-decoration: none;\">Add Post</a>
        </button>
    {% else %}
        <div class = \"anonymous-welcome\">
            <p>Welcome, {{ anonymous_name }}</p>
            <p>Last request: {{ seconds_since_last_request }} seconds ago</p>
        </div>
    {% endif %}
    <div class=\"posts-container\">
        <h2>Recent Posts</h2>
        {% include 'posts/tablePosts.html.twig' %}
    </div>
        
    
    
{% endblock %}", "router/home.html.twig", "/media/sf_dossier_partage/symfony-session/ex/templates/router/home.html.twig");
    }
}
