<?php

namespace Axioma\FiltrationBundle\Form\Type;

use Axioma\FiltrationBundle\CallableFunction\Validator\AppendFormFieldsFunctionValidator;
use Axioma\FiltrationBundle\Filter\AbstractFilter;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

/**
 * Class FilterType
 * @package Axioma\FiltrationBundle\Form\Type
 */
class FilterType extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            /** @var \Axioma\FiltrationBundle\Filter\AbstractFilter $filter */
            $filter = $event->getData();
            $form = $event->getForm();

            if ($filter instanceof AbstractFilter && $filter->getHasForm()) {
                $form->add('title', HiddenType::class, array(
                    'disabled' => true,
                    'label'    => $filter->getTitle(),
                ));

                $this->doAppendFormFields($filter, $form);
            }
        });
    }

    /**
     * {@inheritDoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'Axioma\FiltrationBundle\Filter\AbstractFilter'
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getBlockPrefix()
    {
        return 'axioma_flr';
    }

    /**
     * Applies correct appendFormFields() function.
     *
     * @param AbstractFilter $filter
     * @param FormInterface  $form
     *
     * @return AbstractFilter
     * @throws \Exception
     */
    protected function doAppendFormFields(AbstractFilter $filter, FormInterface $form)
    {
        if (!is_callable($filter->getAppendFormFieldsFunction())) {
            $filter->appendFormFieldsToForm($form);

            return $filter;
        }

        $callableFunction = $filter->getAppendFormFieldsFunction();
        $validator = new AppendFormFieldsFunctionValidator($callableFunction);

        if (!$validator->isValid()) {
            throw $validator->getException();
        }

        call_user_func($callableFunction, $filter, $form);

        return $filter;
    }
}
