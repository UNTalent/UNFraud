<?php

namespace App\ValueResolver;

use App\Entity\Domain;
use App\Repository\DomainRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Resolves controller arguments typed Domain from the "host" request attribute.
 */
class DomainValueResolver implements ValueResolverInterface
{
    public function __construct(private DomainRepository $domainRepository)
    {
    }

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        if ($argument->getType() !== Domain::class) {
            return [];
        }

        $host = $request->attributes->get('host', $request->query->get('host'));
        if ($domain = $this->domainRepository->findOneByHost($host)) {
            return [$domain];
        }

        throw new NotFoundHttpException("Domain $host not found");
    }
}
