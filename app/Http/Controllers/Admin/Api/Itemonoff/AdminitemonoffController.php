<?php

namespace App\Http\Controllers\Admin\Api\Itemonoff;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Helper\BaseApiController;
use App\Http\Requests\Commonvalidation\Api\Common\SearchRequest;
use App\Http\Requests\Commonvalidation\Api\Common\UuidApiRequest;
use App\Repository\Admin\Api\Interfacelayer\Itemonoff\IAdminitemonoffApiRepository;
use Illuminate\Http\Request;

class AdminitemonoffController extends BaseApiController
{

    public $itemonoff;

    public function __construct(IAdminitemonoffApiRepository $itemonoff)
    {
        $this->itemonoff = $itemonoff;
    }

    public function admingetitemwiselist(SearchRequest $request)
    {
        try {

            return $this->callrepofuncion('itemonoff', 'admingetitemwiselist', null, false);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'admingetitemwiselist', $e->getMessage(), false, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'admingetitemwiselist', $e->getMessage(), false, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'admingetitemwiselist', $e->getMessage(), false, 404);
        }
    }

    public function adminitemonoff(UuidApiRequest $request)
    {
        try {
            return $this->callrepofuncion('itemonoff', 'adminitemonoff', null, false);

        } catch (Exception $e) {
            return $this->exceptionone(null, 'adminitemonoff', $e->getMessage(), false, 404);
        } catch (QueryException $e) {
            return $this->exceptiontwo(null, 'adminitemonoff', $e->getMessage(), false, 404);
        } catch (PDOException $e) {
            return $this->exceptionthree(null, 'adminitemonoff', $e->getMessage(), false, 404);
        }
    }

}
