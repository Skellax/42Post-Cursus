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

/* barNav.html.twig */
class __TwigTemplate_29057161a23cdf469a95d24c2a4c7039 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "barNav.html.twig"));

        // line 1
        yield "<nav>
    <ul>
    ";
        // line 3
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 3, $this->source); })()), "session", [], "any", false, false, false, 3), "get", ["user_id"], "method", false, false, false, 3)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 4
            yield "        <li>
            <a href=\"";
            // line 5
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
            yield "\">Home</a>
        </li>
            ";
            // line 7
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 7, $this->source); })()), "session", [], "any", false, false, false, 7), "get", ["is_admin"], "method", false, false, false, 7)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 8
                yield "                <li>
                    <a href=\"";
                // line 9
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin");
                yield "\">Admin</a>
                </li>
            ";
            }
            // line 12
            yield "        <li>
            <a href=\"";
            // line 13
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
            yield "\">Logout</a>
        </li>
        ";
        } else {
            // line 16
            yield "            <li>
                <a href=\"";
            // line 17
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
            yield "\">Home</a>
            </li>
            <li>
                <a href=\"";
            // line 20
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_connexion");
            yield "\">Login</a>
            </li>
            <li>
                <a href=\"";
            // line 23
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
            yield "\">Register</a>
            </li>
        ";
        }
        // line 26
        yield "    </ul>
</nav>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "barNav.html.twig";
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
        return array (  100 => 26,  94 => 23,  88 => 20,  82 => 17,  79 => 16,  73 => 13,  70 => 12,  64 => 9,  61 => 8,  59 => 7,  54 => 5,  51 => 4,  49 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<nav>
    <ul>
    {% if app.session.get('user_id') %}
        <li>
            <a href=\"{{ path('app_home') }}\">Home</a>
        </li>
            {% if app.session.get('is_admin') %}
                <li>
                    <a href=\"{{ path('app_admin') }}\">Admin</a>
                </li>
            {% endif %}
        <li>
            <a href=\"{{ path('app_logout') }}\">Logout</a>
        </li>
        {% else %}
            <li>
                <a href=\"{{ path('app_home') }}\">Home</a>
            </li>
            <li>
                <a href=\"{{ path('app_connexion') }}\">Login</a>
            </li>
            <li>
                <a href=\"{{ path('app_register') }}\">Register</a>
            </li>
        {% endif %}
    </ul>
</nav>", "barNav.html.twig", "/media/sf_dossier_partage/symfony-session/ex/templates/barNav.html.twig");
    }
}
