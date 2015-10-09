<?php

namespace Axioma\FiltrationBundle\Filter\Doctrine\ORM;

use Axioma\FiltrationBundle\Filter\AbstractNumberFilter;
use Doctrine\ORM\QueryBuilder as Builder;
use Symfony\Component\Validator\ExecutionContextInterface;

/**
 * Class NumberFilter
 * @package Axioma\FiltrationBundle\Filter\Doctrine\ORM
 */
class NumberFilter extends AbstractNumberFilter
{
    /**
     * {@inheritDoc}
     */
    public function applyFilter($queryBuilder)
    {
        if (!($queryBuilder instanceof Builder)) {
            throw new \Exception();
        }

        // todo: implement orm filtration

        return $this;
    }

    /**
     * Validate values
     *
     * @param ExecutionContextInterface $context
     */
    public function validate(ExecutionContextInterface $context)
    {
        if ($this->getFromValue() && $this->getToValue() && $this->getFromValue() > $this->getToValue()) {
            $context->addViolationAt('fromValue', 'Начальное значение не может быть больше конечного');
        }
    }
}