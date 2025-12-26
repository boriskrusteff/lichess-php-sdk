<?php
/**
 * OpeningExplorerPlayerMovesInner
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Model;

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * OpeningExplorerPlayerMovesInner Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class OpeningExplorerPlayerMovesInner implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'OpeningExplorerPlayer_moves_inner';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'uci' => 'string',
        'san' => 'string',
        'average_opponent_rating' => 'int',
        'performance' => 'int',
        'white' => 'int',
        'draws' => 'int',
        'black' => 'int',
        'game' => '\Lichess\Model\OpeningExplorerPlayerGame',
        'opening' => '\Lichess\Model\OpeningExplorerOpening'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'uci' => null,
        'san' => null,
        'average_opponent_rating' => null,
        'performance' => null,
        'white' => null,
        'draws' => null,
        'black' => null,
        'game' => null,
        'opening' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'uci' => false,
        'san' => false,
        'average_opponent_rating' => false,
        'performance' => false,
        'white' => false,
        'draws' => false,
        'black' => false,
        'game' => true,
        'opening' => true
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'uci' => 'uci',
        'san' => 'san',
        'average_opponent_rating' => 'averageOpponentRating',
        'performance' => 'performance',
        'white' => 'white',
        'draws' => 'draws',
        'black' => 'black',
        'game' => 'game',
        'opening' => 'opening'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'uci' => 'setUci',
        'san' => 'setSan',
        'average_opponent_rating' => 'setAverageOpponentRating',
        'performance' => 'setPerformance',
        'white' => 'setWhite',
        'draws' => 'setDraws',
        'black' => 'setBlack',
        'game' => 'setGame',
        'opening' => 'setOpening'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'uci' => 'getUci',
        'san' => 'getSan',
        'average_opponent_rating' => 'getAverageOpponentRating',
        'performance' => 'getPerformance',
        'white' => 'getWhite',
        'draws' => 'getDraws',
        'black' => 'getBlack',
        'game' => 'getGame',
        'opening' => 'getOpening'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('uci', $data ?? [], null);
        $this->setIfExists('san', $data ?? [], null);
        $this->setIfExists('average_opponent_rating', $data ?? [], null);
        $this->setIfExists('performance', $data ?? [], null);
        $this->setIfExists('white', $data ?? [], null);
        $this->setIfExists('draws', $data ?? [], null);
        $this->setIfExists('black', $data ?? [], null);
        $this->setIfExists('game', $data ?? [], null);
        $this->setIfExists('opening', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['uci'] === null) {
            $invalidProperties[] = "'uci' can't be null";
        }
        if ($this->container['san'] === null) {
            $invalidProperties[] = "'san' can't be null";
        }
        if ($this->container['average_opponent_rating'] === null) {
            $invalidProperties[] = "'average_opponent_rating' can't be null";
        }
        if ($this->container['performance'] === null) {
            $invalidProperties[] = "'performance' can't be null";
        }
        if ($this->container['white'] === null) {
            $invalidProperties[] = "'white' can't be null";
        }
        if ($this->container['draws'] === null) {
            $invalidProperties[] = "'draws' can't be null";
        }
        if ($this->container['black'] === null) {
            $invalidProperties[] = "'black' can't be null";
        }
        if ($this->container['game'] === null && !$this->isNullableSetToNull('game')) {
            $invalidProperties[] = "'game' can't be null";
        }
        if ($this->container['opening'] === null && !$this->isNullableSetToNull('opening')) {
            $invalidProperties[] = "'opening' can't be null";
        }
        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets uci
     *
     * @return string
     */
    public function getUci()
    {
        return $this->container['uci'];
    }

    /**
     * Sets uci
     *
     * @param string $uci uci
     *
     * @return self
     */
    public function setUci($uci)
    {
        if (is_null($uci)) {
            throw new \InvalidArgumentException('non-nullable uci cannot be null');
        }
        $this->container['uci'] = $uci;

        return $this;
    }

    /**
     * Gets san
     *
     * @return string
     */
    public function getSan()
    {
        return $this->container['san'];
    }

    /**
     * Sets san
     *
     * @param string $san san
     *
     * @return self
     */
    public function setSan($san)
    {
        if (is_null($san)) {
            throw new \InvalidArgumentException('non-nullable san cannot be null');
        }
        $this->container['san'] = $san;

        return $this;
    }

    /**
     * Gets average_opponent_rating
     *
     * @return int
     */
    public function getAverageOpponentRating()
    {
        return $this->container['average_opponent_rating'];
    }

    /**
     * Sets average_opponent_rating
     *
     * @param int $average_opponent_rating average_opponent_rating
     *
     * @return self
     */
    public function setAverageOpponentRating($average_opponent_rating)
    {
        if (is_null($average_opponent_rating)) {
            throw new \InvalidArgumentException('non-nullable average_opponent_rating cannot be null');
        }
        $this->container['average_opponent_rating'] = $average_opponent_rating;

        return $this;
    }

    /**
     * Gets performance
     *
     * @return int
     */
    public function getPerformance()
    {
        return $this->container['performance'];
    }

    /**
     * Sets performance
     *
     * @param int $performance performance
     *
     * @return self
     */
    public function setPerformance($performance)
    {
        if (is_null($performance)) {
            throw new \InvalidArgumentException('non-nullable performance cannot be null');
        }
        $this->container['performance'] = $performance;

        return $this;
    }

    /**
     * Gets white
     *
     * @return int
     */
    public function getWhite()
    {
        return $this->container['white'];
    }

    /**
     * Sets white
     *
     * @param int $white white
     *
     * @return self
     */
    public function setWhite($white)
    {
        if (is_null($white)) {
            throw new \InvalidArgumentException('non-nullable white cannot be null');
        }
        $this->container['white'] = $white;

        return $this;
    }

    /**
     * Gets draws
     *
     * @return int
     */
    public function getDraws()
    {
        return $this->container['draws'];
    }

    /**
     * Sets draws
     *
     * @param int $draws draws
     *
     * @return self
     */
    public function setDraws($draws)
    {
        if (is_null($draws)) {
            throw new \InvalidArgumentException('non-nullable draws cannot be null');
        }
        $this->container['draws'] = $draws;

        return $this;
    }

    /**
     * Gets black
     *
     * @return int
     */
    public function getBlack()
    {
        return $this->container['black'];
    }

    /**
     * Sets black
     *
     * @param int $black black
     *
     * @return self
     */
    public function setBlack($black)
    {
        if (is_null($black)) {
            throw new \InvalidArgumentException('non-nullable black cannot be null');
        }
        $this->container['black'] = $black;

        return $this;
    }

    /**
     * Gets game
     *
     * @return \Lichess\Model\OpeningExplorerPlayerGame|null
     */
    public function getGame()
    {
        return $this->container['game'];
    }

    /**
     * Sets game
     *
     * @param \Lichess\Model\OpeningExplorerPlayerGame|null $game game
     *
     * @return self
     */
    public function setGame($game)
    {
        if (is_null($game)) {
            array_push($this->openAPINullablesSetToNull, 'game');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('game', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['game'] = $game;

        return $this;
    }

    /**
     * Gets opening
     *
     * @return \Lichess\Model\OpeningExplorerOpening|null
     */
    public function getOpening()
    {
        return $this->container['opening'];
    }

    /**
     * Sets opening
     *
     * @param \Lichess\Model\OpeningExplorerOpening|null $opening opening
     *
     * @return self
     */
    public function setOpening($opening)
    {
        if (is_null($opening)) {
            array_push($this->openAPINullablesSetToNull, 'opening');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('opening', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['opening'] = $opening;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


